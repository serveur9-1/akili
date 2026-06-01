const mongoose = require("mongoose");

const merchantServiceSchema = new mongoose.Schema(
	{
		callbackfront: { type: String, required: true },
		idServiceType: { type: String, required: true },
		returnUrl: { type: String },
		active: { type: Boolean, default: false },
	},
	{ 
		timestamps: true,
		toJSON: {
			transform(doc, ret){
				delete ret.__v;
			}
		},
	}
);

const MerchantServiceModel = mongoose.model("MerchantService", merchantServiceSchema);

module.exports = MerchantServiceModel;