const mongoose = require('mongoose');



var connSchema = new mongoose.Schema({
  

    idUser: {
        type: String 
    },
    idConnexion: {
        type: String  
    },
    callbackUrl:{
        type: String 
    },
    returnUrl:{
        type: String 
    },
    idTransaction:{
        type: String
    },
    status: {
        type: Boolean,
        default: true
    }
},{ timestamps: true});


mongoose.model('connexionAkiPay', connSchema);