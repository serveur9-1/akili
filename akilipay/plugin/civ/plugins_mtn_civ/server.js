var app = require('./src/settings/app');
const loggers = require('./src/logger/logger');
const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');
var __dirname=''

var port = process.env.PORT;

http.createServer(app).listen(port, () => {
    loggers.info(`Server started at port : ${process.env.PORT}`)
});