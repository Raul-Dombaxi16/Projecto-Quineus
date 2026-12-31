
import http from "node:http";
import app from "./app.js";

const servidor = http.createServer(app);

const PORT = 3000;

servidor.listen(PORT, () => {
    console.log(`Servidor iniciado na porta ${PORT}`);
});
