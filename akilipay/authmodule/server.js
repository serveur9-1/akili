var app = require('./src/settings/app');
const {
    initServerSocket
} = require('./src/webSocket/io.controller');
const loggers = require('./src/logger/logger');
/* const { Emitter } = require("@socket.io/mongo-emitter"); */
const https = require('https');
const fs = require('fs');
const path = require('path');
var __dirname=''

var port = process.env.PORT;
/* On récupère notre clé privée et notre certificat (ici ils se trouvent dans le dossier certificate) */
const key = fs.readFileSync(path.join(__dirname, 'certificate', 'server.key'));
const cert = fs.readFileSync(path.join(__dirname, 'certificate', 'server.cert'));

const options = { key, cert };

/*

https.createServer(options, app).listen(port, () => {
    loggers.info(`Server started at port : ${process.env.PORT}`)
  });*/
const http = initServerSocket(app);
http.listen(process.env.PORT, () => loggers.info(`Server started at port : ${process.env.PORT}`));
