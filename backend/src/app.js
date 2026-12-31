
export default function app(req, res) {

    res.writeHead(200, {
        "Content-Type": "text/plain; charset=utf-8"
    });

    res.end("Aplicação Quineus está funcionando!");

}
