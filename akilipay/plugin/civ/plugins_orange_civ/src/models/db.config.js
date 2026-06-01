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

    
  /*
    const mongoCollection = MongoClient.db(process.env.MONGODB_URI).collection("socket.io-adapter-events");
    const emitter = new Emitter(mongoCollection);
  
    setInterval(() => {
      emitter.emit("ping", new Date());
    }, 1000);*/
  }
  
  main();
  require('./monit/log.model');
