const mongoose = require("mongoose");

const clientSchema = new mongoose.Schema(
	{
		firstname: { type: String, required: true },
		lastname: { type: String, required: true },
		gender: { type: String,},
		dayOfBirth: { type: String, },
		contact: { type: String, },
		domicile: { type: String },
		segment: { type: String },
		geolocalisation: {
			longitude: { type: Number },
			latitude: { type: Number },
		},
		haveAccount: { type: Boolean, default: false },
		idUser: { type: mongoose.Schema.Types.ObjectId, ref: "User" },
	},
	{ 
		timestamps: true,
		toJSON: {
			transform(doc, ret){
				delete ret.password;
				delete ret.__v;
			}
		},
	}
);

const ClientModel = mongoose.model("Client", clientSchema);

module.exports = ClientModel;
