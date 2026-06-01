var app = require('./src/settings/app');
/*const {
    initServerSocket
} = require('./src/webSocket/io.controller');*/
const loggers = require('./src/logger/logger');
/* const { Emitter } = require("@socket.io/mongo-emitter"); */
const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');

var port = process.env.PORT;

http.createServer(app).listen(port, () => {
    loggers.info(`Server started at port : ${process.env.PORT}`)
});
