use axum::{Router,Json,extract::State,http::{StatusCode,HeaderMap},routing::{get,post}};
use rusqlite::{Connection,params};
use serde::Deserialize;
use serde_json::{json,Value};
use std::sync::{Arc,Mutex};
use argon2::{Argon2,PasswordHasher,PasswordVerifier,password_hash::{SaltString,PasswordHash}};
use rand::rngs::OsRng;
type Db=Arc<Mutex<Connection>>;
type Err=(StatusCode, &'static str);
fn bad()->Err{(StatusCode::BAD_REQUEST,"Invalid request")}
fn internal<T>(_:T)->Err{(StatusCode::INTERNAL_SERVER_ERROR,"Database error")}
fn auth(h:&HeaderMap,db:&Connection)->Result<String,Err>{
 let token=h.get("authorization").and_then(|v|v.to_str().ok()).and_then(|v|v.strip_prefix("Bearer ")).ok_or((StatusCode::UNAUTHORIZED,"Login required"))?;
 db.query_row("SELECT username FROM sessions WHERE token=?1 AND expires>unixepoch()",[token],|r|r.get(0)).map_err(|_|(StatusCode::UNAUTHORIZED,"Invalid session"))
}
#[derive(Deserialize)] struct Credentials{username:String,password:String,invite:Option<String>}
async fn register(State(db):State<Db>,Json(c):Json<Credentials>)->Result<Json<Value>,Err>{
 let invite=std::env::var("AVENZIA_INVITE").map_err(internal)?;
 if c.invite.as_deref()!=Some(invite.as_str()) || c.username.len()<3 || c.username.len()>32 || !c.username.chars().all(|x|x.is_ascii_alphanumeric()||x=='_') || c.password.len()<12 || c.password.len()>128{return Err(bad())}
 let hash=Argon2::default().hash_password(c.password.as_bytes(),&SaltString::generate(&mut OsRng)).map_err(internal)?.to_string();
 db.lock().map_err(internal)?.execute("INSERT INTO users VALUES (?1,?2)",params![c.username.to_lowercase(),hash]).map_err(|_|bad())?;
 Ok(Json(json!({"ok":true})))
}
async fn login(State(db):State<Db>,Json(c):Json<Credentials>)->Result<Json<Value>,Err>{
 if c.password.len()>128 || c.username.len()>32{return Err(bad())}
 let db=db.lock().map_err(internal)?;
 let username=c.username.to_lowercase();
 let hash:String=db.query_row("SELECT hash FROM users WHERE username=?1",[&username],|r|r.get(0)).map_err(|_|(StatusCode::UNAUTHORIZED,"Invalid credentials"))?;
 Argon2::default().verify_password(c.password.as_bytes(),&PasswordHash::new(&hash).map_err(internal)?).map_err(|_|(StatusCode::UNAUTHORIZED,"Invalid credentials"))?;
 let token=uuid::Uuid::new_v4().to_string()+&uuid::Uuid::new_v4().to_string();
 db.execute("INSERT INTO sessions VALUES (?1,?2,unixepoch()+86400)",params![token,username]).map_err(internal)?;
 Ok(Json(json!({"token":token,"username":username})))
}
#[derive(Deserialize)]struct Message{body:String}
async fn send(State(db):State<Db>,h:HeaderMap,Json(m):Json<Message>)->Result<Json<Value>,Err>{
 if m.body.trim().is_empty()||m.body.len()>4000{return Err(bad())}
 let db=db.lock().map_err(internal)?;let user=auth(&h,&db)?;
 db.execute("INSERT INTO messages(username,body) VALUES (?1,?2)",params![user,m.body]).map_err(internal)?;
 Ok(Json(json!({"ok":true})))
}
async fn messages(State(db):State<Db>,h:HeaderMap)->Result<Json<Value>,Err>{
 let db=db.lock().map_err(internal)?;auth(&h,&db)?;
 let mut stmt=db.prepare("SELECT id,username,body FROM messages ORDER BY id DESC LIMIT 100").map_err(internal)?;
 let mut rows=stmt.query_map([],|r|Ok(json!({"id":r.get::<_,i64>(0)?,"username":r.get::<_,String>(1)?,"body":r.get::<_,String>(2)?}))).map_err(internal)?.collect::<Result<Vec<_>,_>>().map_err(internal)?; rows.reverse();Ok(Json(json!(rows)))
}
#[tokio::main]async fn main(){
 let invite=std::env::var("AVENZIA_INVITE").expect("Set AVENZIA_INVITE");assert!(invite.len()>=24,"Invite must have 24 characters");
 std::fs::create_dir_all("data").unwrap();
 let db=Connection::open("data/avenzia.sqlite").unwrap();
 db.execute_batch("PRAGMA journal_mode=WAL; CREATE TABLE IF NOT EXISTS users(username TEXT PRIMARY KEY,hash TEXT NOT NULL); CREATE TABLE IF NOT EXISTS sessions(token TEXT PRIMARY KEY,username TEXT NOT NULL,expires INTEGER NOT NULL); CREATE TABLE IF NOT EXISTS messages(id INTEGER PRIMARY KEY,username TEXT NOT NULL,body TEXT NOT NULL);").unwrap();
 let app=Router::new().route("/health",get(||async{Json(json!({"status":"ok","version":"0.1.0"}))})).route("/api/register",post(register)).route("/api/login",post(login)).route("/api/messages",get(messages).post(send)).layer(axum::extract::DefaultBodyLimit::max(16384)).with_state(Arc::new(Mutex::new(db)));
 let port=std::env::var("SERVER_PORT").unwrap_or("30050".into());let listener=tokio::net::TcpListener::bind(format!("0.0.0.0:{port}")).await.unwrap();println!("Avenzia listening on {port}");axum::serve(listener,app).await.unwrap();
}
