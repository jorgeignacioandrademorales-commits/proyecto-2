/**
 * Prepara una solicitud POST para enviar JSON al servidor.
 * @param {string} url - La URL del endpoint del servidor
 * @param {object} datos - Los datos a enviar como JSON
 * @return {Promise<Response>} Una promesa que resuelve con la respuesta del servidor
 */
export function enviaJsonRecibeJson(url, datos) {
 return fetch(
  url,
  {
   method: "POST",
   headers: {
    "Content-Type": "application/json; charset=utf-8",
    "Accept": "application/json, application/problem+json"
   },
   body: JSON.stringify(datos)
  }
 )
}
