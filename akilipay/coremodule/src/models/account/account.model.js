const mongoose = require('mongoose');

const accountSchema = new mongoose.Schema({
    status: {
        type: Boolean,
        default: true
    },
    idClient: {
        type : mongoose.Schema.Types.ObjectId,
        ref : 'Client'
    },
    numAccount: {
        type: String,
    },
    type: {
        type: String,
        enum: ["COURANT", "EPARGNE"]
    }
}, {timestamps: true});

mongoose.model('Account', accountSchema);