const mongoose = require('mongoose');
const loggers = require('../logger/logger');
/* const { Emitter } = require("@socket.io/mongo-emitter"); */
const { MongoClient } = require("mongodb");


const main = async () => {
  mongoose.connect(process.env.MONGODB_URI, { 
    useNewUrlParser: true, 
    useUnifiedTopology: true, 
    /* useFindAndModify: false, 
    useCreateIndex: true  */
}, (err) => {
    if (!err) { loggers.info('MongoDB connection succeeded.'); }
    else { loggers.error('Error in MongoDB connection : ' + JSON.stringify(err, undefined, 2)); }
});

   
  }
  
  main();


require('./monit/log.model')
require('./infoConnexion/connexionPay.model')

require('./users/users.model');
require('./users/role.model');
require('./users/profil.model');
require('./currency/currency.model');
require('./account/account.model');
require('./address/address.model');
require('./address/country.model');
require('./merchant/merchant.model');
require('./merchant/merchant_type.model');
require('./transactions/transaction.model');
require('./merchant_service/merchant_service.model')
require('./merchant_service/merchant_service_payment_mean.model')
require('./merchant_service/merchant_service_type.model')
require('./transactions/payment_mean.model')
require('./transactions/payment_mode.model')
require('./transactions/transaction.model')
