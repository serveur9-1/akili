const mongoose = require("mongoose");

const profilSchema = new mongoose.Schema({
    firstname: {type: String},
    lastname: {type: String},
    isAvaible:{type: Boolean, default: true},
    idUser: { type: mongoose.Schema.Types.ObjectId, ref: 'User' },
    idRole: { type: mongoose.Schema.Types.ObjectId, ref: 'Role' },
   
},
{timestamps: true})

const ProfilModel = mongoose.model('Profil', profilSchema)

module.exports = ProfilModel