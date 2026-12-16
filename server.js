// Serveur Node.js (port 3000) - API REST, sans dépendance
const http = require('http');

http.createServer(async (req, res) => {
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Content-Type', 'application/json');

  if (req.method === 'GET' && req.url === '/api/hello') {
    res.end(JSON.stringify({ from: 'node', message: 'Bonjour depuis Node.js' }));
  } else if (req.method === 'GET' && req.url === '/api/php') {
    // Node interroge PHP
    const r = await fetch('http://localhost:8000/api/hello');
    res.end(JSON.stringify({ from: 'node', php_a_repondu: await r.json() }));
  } else {
    res.statusCode = 404;
    res.end(JSON.stringify({ error: 'Not found' }));
  }
}).listen(3000, () => console.log('Node sur http://localhost:3000'));
