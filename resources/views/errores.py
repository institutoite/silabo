# -*- coding: utf-8 -*-
"""
Algoritmo para revisar errores ortográficos/redacción en
https://tramitesddrr.organojudicial.gob.bo

Requiere:
    pip install selenium webdriver-manager language-tool-python pandas openpyxl beautifulsoup4

Notas:
- Usa el buscador del sitio.
- Para 1. a 9. busca "1. ", "2. ", ..., "9. "  (con espacio obligatorio)
- Para 10. a 53. busca "10.", "11.", etc. (el espacio es opcional, aquí usamos sin espacio)
- Hace clic en la sugerencia correcta.
- Extrae el título del trámite y el texto desplegado.
- Detecta errores con LanguageTool.
- Exporta un Excel con una hoja por trámite.
"""

import re
import time
import unicodedata
from collections import OrderedDict

import pandas as pd
import language_tool_python

from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from webdriver_manager.chrome import ChromeDriverManager


URL = "https://tramitesddrr.organojudicial.gob.bo"


# ========= CONFIG =========
HEADLESS = False
ESPERA = 15
ARCHIVO_SALIDA = "errores_tramites_ddrr.xlsx"


# ========= UTILIDADES =========
def normalizar_texto(s: str) -> str:
    s = s.replace("\xa0", " ")
    s = re.sub(r"[ \t]+", " ", s)
    s = re.sub(r"\n{2,}", "\n\n", s)
    return s.strip()


def sin_acentos(s: str) -> str:
    return "".join(
        c for c in unicodedata.normalize("NFD", s)
        if unicodedata.category(c) != "Mn"
    )


def termino_busqueda(numero: int) -> str:
    # Regla pedida por usted
    if 1 <= numero <= 9:
        return f"{numero}. "
    return f"{numero}."


def obtener_numero_y_titulo(texto_sugerencia: str):
    """
    Ejemplo:
    '10. INSCRIPCIÓN DE CANCELACIÓN DE ANOTACIÓN PREVENTIVA'
    -> (10, '10. INSCRIPCIÓN DE CANCELACIÓN DE ANOTACIÓN PREVENTIVA')
    """
    texto_sugerencia = normalizar_texto(texto_sugerencia)
    m = re.match(r"^\s*(\d+)\.\s*(.+)$", texto_sugerencia)
    if not m:
        return None, texto_sugerencia
    numero = int(m.group(1))
    titulo = f"{numero}. {m.group(2).strip()}"
    return numero, titulo


def quitar_duplicados_filas(filas):
    vistos = set()
    salida = []
    for fila in filas:
        clave = (
            fila["Error (tal cual)"].strip().lower(),
            fila["Corrección"].strip().lower(),
            fila["Regla ortográfica"].strip().lower(),
        )
        if clave not in vistos:
            vistos.add(clave)
            salida.append(fila)
    # Reenumerar
    for i, fila in enumerate(salida, start=1):
        fila["#"] = i
    return salida


def construir_fila(match, texto):
    """
    Convierte un match de LanguageTool a fila de salida.
    """
    error = match.context[match.offsetInContext: match.offsetInContext + match.errorLength].strip()
    if not error:
        # respaldo
        error = texto[match.offset: match.offset + match.errorLength].strip()

    correccion = ""
    if match.replacements:
        correccion = match.replacements[0]

    regla = match.ruleIssueType or ""
    mensaje = match.message or ""

    # Traducir algunas reglas a nombres más claros
    mapa_reglas = {
        "misspelling": "Posible error ortográfico",
        "typographical": "Posible error tipográfico",
        "grammar": "Posible error gramatical",
        "duplication": "Palabra duplicada",
        "style": "Problema de estilo/redacción",
        "whitespace": "Espaciado incorrecto",
        "inconsistency": "Inconsistencia de escritura",
        "uncategorized": "Observación lingüística",
    }

    regla_legible = mapa_reglas.get(regla, regla if regla else "Observación lingüística")

    return {
        "#": 0,
        "Error (tal cual)": error,
        "Corrección": correccion,
        "Regla ortográfica": f"{regla_legible}: {mensaje}".strip(": ")
    }


def filtrar_matches(matches, texto):
    """
    Filtra falsos positivos frecuentes en textos legales/administrativos.
    Ajuste esta lista según lo que vaya encontrando.
    """
    ignorar_reglas = {
        # Agregue aquí IDs que generen mucho ruido
    }

    ignorar_terminos = {
        "dd.rr", "ddrr", "inra", "ley 247", "nº131/2016", "dir.nal.dd.rr.",
        "anticresis", "usufructuario", "sub inscripción", "subinscripción"
    }

    salida = []
    texto_lower = sin_acentos(texto.lower())

    for m in matches:
        if getattr(m, "ruleId", None) in ignorar_reglas:
            continue

        fragmento = texto[m.offset:m.offset + m.errorLength].strip()
        frag_norm = sin_acentos(fragmento.lower())

        if frag_norm in ignorar_terminos:
            continue

        salida.append(m)

    return salida


# ========= SELENIUM =========
def iniciar_driver():
    options = webdriver.ChromeOptions()
    if HEADLESS:
        options.add_argument("--headless=new")
    options.add_argument("--start-maximized")
    options.add_argument("--disable-blink-features=AutomationControlled")
    options.add_argument("--lang=es-ES")
    service = Service(ChromeDriverManager().install())
    driver = webdriver.Chrome(service=service, options=options)
    return driver


def abrir_sitio(driver):
    driver.get(URL)
    WebDriverWait(driver, ESPERA).until(
        EC.presence_of_element_located((By.TAG_NAME, "body"))
    )


def encontrar_input_busqueda(driver):
    """
    Puede requerir ajuste fino según el HTML real.
    Busca un input cercano a 'Coincidir con el nombre'.
    """
    inputs = driver.find_elements(By.TAG_NAME, "input")
    visibles = [i for i in inputs if i.is_displayed() and i.is_enabled()]
    if not visibles:
        raise RuntimeError("No se encontró el input del buscador.")
    # Normalmente el último input visible es el buscador de trámites
    return visibles[-1]


def limpiar_y_escribir(input_el, texto):
    input_el.click()
    input_el.send_keys(Keys.CONTROL, "a")
    input_el.send_keys(Keys.DELETE)
    time.sleep(0.5)
    input_el.send_keys(texto)
    time.sleep(1.2)


def obtener_sugerencias(driver):
    """
    Recupera elementos clicables del listado de sugerencias.
    Puede requerir ajuste según la estructura real del sitio.
    """
    candidatos = driver.find_elements(By.XPATH, "//*[self::li or self::a or self::div or self::button]")
    sugerencias = []

    for el in candidatos:
        try:
            txt = normalizar_texto(el.text)
            if re.match(r"^\d+\.\s+\S+", txt):
                if el.is_displayed():
                    sugerencias.append(el)
        except Exception:
            pass

    # Quitar duplicados por texto
    unicos = OrderedDict()
    for el in sugerencias:
        txt = normalizar_texto(el.text)
        if txt not in unicos:
            unicos[txt] = el

    return list(unicos.values())


def click_en_tramite(driver, numero):
    """
    Escribe el patrón y hace clic en la sugerencia exacta.
    """
    patron = termino_busqueda(numero)
    input_busqueda = encontrar_input_busqueda(driver)
    limpiar_y_escribir(input_busqueda, patron)

    sugerencias = obtener_sugerencias(driver)
    if not sugerencias:
        raise RuntimeError(f"No aparecieron sugerencias para {numero}.")

    elegido = None
    titulo_elegido = None

    for el in sugerencias:
        txt = normalizar_texto(el.text)
        n, titulo = obtener_numero_y_titulo(txt)
        if n == numero:
            elegido = el
            titulo_elegido = titulo
            break

    if elegido is None:
        textos = [normalizar_texto(x.text) for x in sugerencias]
        raise RuntimeError(f"No se encontró la sugerencia exacta para {numero}. Sugerencias: {textos}")

    driver.execute_script("arguments[0].scrollIntoView({block:'center'});", elegido)
    time.sleep(0.5)
    driver.execute_script("arguments[0].click();", elegido)
    time.sleep(1.5)

    return titulo_elegido


def extraer_bloque_tramite(driver, titulo):
    """
    Intenta ubicar el bloque desplegado que corresponde al trámite clicado.
    Estrategia: buscar el encabezado exacto y tomar texto cercano.
    """
    xpath_titulo = f"//*[normalize-space()='{titulo}']"
    encabezado = WebDriverWait(driver, ESPERA).until(
        EC.presence_of_element_located((By.XPATH, xpath_titulo))
    )

    # Intentar encontrar contenedor padre útil
    contenedor = encabezado
    for _ in range(5):
        try:
            padre = contenedor.find_element(By.XPATH, "..")
            if padre.text and len(normalizar_texto(padre.text)) > len(titulo) + 80:
                contenedor = padre
                break
            contenedor = padre
        except Exception:
            break

    texto = normalizar_texto(contenedor.text)

    # Si el contenedor quedó muy corto, ampliar
    if len(texto) < 120:
        secciones = driver.find_elements(By.XPATH, "//*[self::section or self::div or self::article]")
        mejor = texto
        for s in secciones:
            try:
                t = normalizar_texto(s.text)
                if titulo in t and len(t) > len(mejor):
                    mejor = t
            except Exception:
                pass
        texto = mejor

    return texto


# ========= ANÁLISIS LINGÜÍSTICO =========
def revisar_texto(tool, texto):
    matches = tool.check(texto)
    matches = filtrar_matches(matches, texto)
    filas = [construir_fila(m, texto) for m in matches]

    # Quitar filas vacías o inútiles
    filas = [
        f for f in filas
        if f["Error (tal cual)"] and f["Regla ortográfica"]
    ]

    filas = quitar_duplicados_filas(filas)
    return filas


# ========= PRINCIPAL =========
def main():
    tool = language_tool_python.LanguageTool("es")
    driver = iniciar_driver()

    resultados = OrderedDict()

    try:
        abrir_sitio(driver)

        for numero in range(1, 54):
            print(f"Procesando trámite {numero}...")
            try:
                titulo = click_en_tramite(driver, numero)
                texto = extraer_bloque_tramite(driver, titulo)

                filas = revisar_texto(tool, texto)

                if not filas:
                    filas = [{
                        "#": 1,
                        "Error (tal cual)": "",
                        "Corrección": "",
                        "Regla ortográfica": "Sin observaciones automáticas. Requiere revisión manual."
                    }]

                resultados[titulo] = filas

            except Exception as e:
                resultados[f"{numero}. ERROR DE EXTRACCIÓN"] = [{
                    "#": 1,
                    "Error (tal cual)": "",
                    "Corrección": "",
                    "Regla ortográfica": f"No se pudo procesar automáticamente: {e}"
                }]

        # Exportar Excel
        with pd.ExcelWriter(ARCHIVO_SALIDA, engine="openpyxl") as writer:
            for titulo, filas in resultados.items():
                df = pd.DataFrame(filas, columns=[
                    "#", "Error (tal cual)", "Corrección", "Regla ortográfica"
                ])
                nombre_hoja = titulo[:31]  # límite de Excel
                df.to_excel(writer, sheet_name=nombre_hoja, index=False)

        print(f"\nArchivo generado: {ARCHIVO_SALIDA}")

    finally:
        driver.quit()
        tool.close()


if __name__ == "__main__":
    main()