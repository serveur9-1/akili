const { MiniSocket } = require('./mini-socket');

const notifyServiceClient = 'notification-service-client';
const notificationServiceClient = 'notification-service-client';
const mongoose = require('mongoose');

const Log = mongoose.model('log');


const options = {
    cors: {
      origin: process.env.APP_URI_ADMIN,
      methods: ["GET", "POST"],
    }
};

const initServerSocket = (app) => {

    const http = require('http').createServer(app);
    const io = require('socket.io')(http, options);
    app.set('io', io);

    io.on("connection", (socket) => {
        
        socket.on("join", async (cool) => {
            try {
                let result = await Log.findOne({ "status": false });
                console.log(result)
              /*  if(!result) {
                    await collection.insertOne({ "_id": gameId, messages: [] });
                }*/
                socket.join(cool);
                socket.emit("joined", cool);
                socket.activeRoom = cool;
            } catch (e) {
                console.error(e);
            }
        });
        socket.on("message", (message) => {});

    });

    return http;
}

const emitBalanceNotification = (app, distributeur) => {

    const io = app.get('io');
    if(typeof io == 'undefined') return;

    const content = editContent(distributeur);
    const message = {
        sender: 'system',
        receiver: 'service-client',
        type: 'balance-alert',
        content: content,
    }
    io.emit(notificationServiceClient, message);
}

const editContent = (distributeur) => {
    const {username, phoneNumber} = distributeur;
    const content = `Distributeur ${username} (numero: ${phoneNumber}), a un solde inférieur 10 % de son dernier rechargement.`;
    return content;
}


module.exports.initServerSocket = initServerSocket;
module.exports.emitBalanceNotification = emitBalanceNotification;
