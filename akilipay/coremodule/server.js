var app = require('./src/settings/app');
const {
    initServerSocket
} = require('./src/webSocket/io.controller');
const loggers = require('./src/logger/logger');
/* const { Emitter } = require("@socket.io/mongo-emitter"); */

var port = process.env.PORT;



const http = initServerSocket(app);
http.listen(process.env.PORT, () => loggers.info(`Server started at port : ${process.env.PORT}`));
