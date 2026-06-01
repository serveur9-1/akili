const mongoose = require("mongoose");

const merchantSchema = new mongoose.Schema(
	{
		code: { type: String },
		name: { type: String},
		merchantId: { type: String },
        idUser: { type: mongoose.Schema.Types.ObjectId, ref: "User" },
		idMerchantType: { type: mongoose.Schema.Types.ObjectId, ref: "Merchant" },
		//idAddress: { type: mongoose.Schema.Types.ObjectId, ref: "Address" },
		active: { type: Boolean, default: false },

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

const MerchantModel = mongoose.model("Merchant", merchantSchema);

module.exports = MerchantModel;