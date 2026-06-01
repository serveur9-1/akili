const mongoose = require("mongoose");

const merchantServicePaymentMeanSchema = new mongoose.Schema(
	{
		label: { type: String, required: true },
		description: { type: String, required: true },
		action: { type: String, required: true },
		connector: { type: String, required: true },
		queue: { type: String, required: true },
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

const MerchantServicePaymentMeanModel = mongoose.model("MerchantServicePaymentMean", merchantServicePaymentMeanSchema);

module.exports = MerchantServicePaymentMeanModel;