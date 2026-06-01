
const notifyServiceClient = 'notification-service-client';
const notificationServiceClient = 'notification-service-client';

class MiniSocket {    
    constructor(io, socket){
        
        this.events = {
            notifyServiceClient: 'notify-service-client',
            notificationServiceClient : 'notification-service-client'
        }
    

        /*
        socket.on(this.events.notifyServiceClient, (params) => {

            const content = this.editContent(params);
            const message = {
                sender: 'system',
                receiver: 'service-client',
                type: 'balanceAlert',
                content: content,
            }
            io.emit(this.events.notificationServiceClient, message);
        });
        */
    }

    editContent(params){
        const {username, phoneNumber} = params;
        const content = `Distributeur ${username} (numero: ${phoneNumber}), a un solde inférieur 10 % de son dernier rechargement`;
        return content;
    }
}

module.exports.MiniSocket = MiniSocket;
