#![cfg_attr(not(debug_assertions), windows_subsystem = "windows")]

use reqwest::{Client, Method, Url};
use serde::Serialize;
use serde_json::Value;
use std::sync::Mutex;
use std::time::Duration;
use tauri::State;

struct Transport {
    client: Client,
    instance: Mutex<Option<Url>>,
}

#[derive(Serialize)]
struct Reply {
    status: u16,
    data: Value,
}

fn validate_origin(instance: &str) -> Result<Url, String> {
    let url = Url::parse(instance).map_err(|_| "Adresse d’instance invalide.")?;
    if url.scheme() != "https"
        || url.host().is_none()
        || !url.username().is_empty()
        || url.password().is_some()
        || url.path() != "/"
        || url.query().is_some()
        || url.fragment().is_some()
    {
        return Err("Indiquez l’origine HTTPS de l’instance.".into());
    }
    Ok(url)
}

fn api_url(origin: &Url, path: &str) -> Result<Url, String> {
    let url = origin.join(path).map_err(|_| "Route invalide.")?;
    let allowed_path =
        url.path().starts_with("/api/v1/") || url.path() == "/.well-known/avenzia-socials";
    if url.origin() != origin.origin()
        || !allowed_path
        || url.fragment().is_some()
        || !url.username().is_empty()
        || url.password().is_some()
    {
        return Err("Route Avenzia invalide.".into());
    }
    Ok(url)
}

#[tauri::command]
fn connect_instance(instance: String, transport: State<Transport>) -> Result<(), String> {
    let origin = validate_origin(&instance)?;
    *transport
        .instance
        .lock()
        .map_err(|_| "Instance indisponible.")? = Some(origin);
    Ok(())
}

#[tauri::command]
async fn api_request(
    transport: State<'_, Transport>,
    method: String,
    path: String,
    body: Option<Value>,
    token: Option<String>,
) -> Result<Reply, String> {
    let url = {
        let instance = transport
            .instance
            .lock()
            .map_err(|_| "Instance indisponible.")?;
        let origin = instance.as_ref().ok_or("Choisissez une instance.")?;
        api_url(origin, &path)?
    };
    let method = match method.as_str() {
        "GET" => Method::GET,
        "POST" => Method::POST,
        "PATCH" => Method::PATCH,
        "PUT" => Method::PUT,
        "DELETE" => Method::DELETE,
        _ => return Err("Méthode indisponible.".into()),
    };
    let mut request = transport
        .client
        .request(method, url)
        .header("Accept", "application/json");
    if let Some(token) = token {
        request = request.bearer_auth(token);
    }
    if let Some(body) = body {
        if body.to_string().len() > 32768 {
            return Err("La requête est trop volumineuse.".into());
        }
        request = request.json(&body);
    }
    let mut response = request
        .send()
        .await
        .map_err(|_| "Connexion à l’instance impossible.")?;
    let status = response.status().as_u16();
    let mut bytes = Vec::new();
    while let Some(chunk) = response
        .chunk()
        .await
        .map_err(|_| "Réponse réseau incomplète.")?
    {
        if bytes.len() + chunk.len() > 4 * 1024 * 1024 {
            return Err("Réponse trop volumineuse.".into());
        }
        bytes.extend_from_slice(&chunk);
    }
    let data = if status == 204 {
        Value::Null
    } else {
        serde_json::from_slice(&bytes).map_err(|_| "Réponse Avenzia invalide.")?
    };
    Ok(Reply { status, data })
}

fn main() {
    let client = Client::builder()
        .redirect(reqwest::redirect::Policy::none())
        .connect_timeout(Duration::from_secs(8))
        .timeout(Duration::from_secs(20))
        .build()
        .expect("Création du client HTTPS");
    tauri::Builder::default()
        .manage(Transport {
            client,
            instance: Mutex::new(None),
        })
        .invoke_handler(tauri::generate_handler![connect_instance, api_request])
        .run(tauri::generate_context!())
        .expect("Démarrage d’Avenzia Socials");
}

#[cfg(test)]
mod tests {
    use super::*;
    #[test]
    fn restricts_transport_to_chosen_https_origin() {
        assert!(validate_origin("http://example.test").is_err());
        assert!(validate_origin("https://user@example.test").is_err());
        let origin = validate_origin("https://example.test").unwrap();
        assert!(api_url(&origin, "/api/v1/users/me").is_ok());
        assert!(api_url(&origin, "//another.test/api/v1/users/me").is_err());
        assert!(api_url(&origin, "/api/v1/../../outside").is_err());
    }
}
