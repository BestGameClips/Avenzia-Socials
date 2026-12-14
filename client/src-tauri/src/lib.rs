#[tauri::command]
async fn api(server:String,path:String,token:Option<String>,body:Option<serde_json::Value>)->Result<serde_json::Value,String>{
 let url=reqwest::Url::parse(&server).map_err(|e|e.to_string())?;
 if url.scheme()!="https" || url.host_str().is_none() || !url.username().is_empty() || url.password().is_some(){return Err("HTTPS required".into())}
 if !["/health","/api/register","/api/login","/api/messages"].contains(&path.as_str()){return Err("Invalid endpoint".into())}
 let client=reqwest::Client::builder().timeout(std::time::Duration::from_secs(15)).redirect(reqwest::redirect::Policy::none()).build().map_err(|e|e.to_string())?;
 let target=format!("{}{}",server.trim_end_matches('/'),path);
 let mut req=if let Some(b)=body{client.post(target).json(&b)}else{client.get(target)};
 if let Some(t)=token{req=req.bearer_auth(t)}
 req.send().await.map_err(|e|e.to_string())?.error_for_status().map_err(|e|e.to_string())?.json().await.map_err(|e|e.to_string())
}
#[cfg_attr(mobile,tauri::mobile_entry_point)]
pub fn run(){tauri::Builder::default().invoke_handler(tauri::generate_handler![api]).run(tauri::generate_context!()).expect("Avenzia startup failed")}
