const http = require("http");

http.createServer((req, res) => {
  res.writeHead(200, { "Content-Type": "application/json; charset=utf-8" });
  res.end(JSON.stringify({ status: "success", message: "Simulated User API is running" }));
}).listen(3000, () => console.log("API running on http://localhost:3000"));