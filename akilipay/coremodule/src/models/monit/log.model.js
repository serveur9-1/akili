const mongoose = require('mongoose');



var logSchema = new mongoose.Schema({
  

    action: {
        type: String  //update password
    },
    status: {
        type: Boolean,
        default: false
    }
});


mongoose.model('log', logSchema);