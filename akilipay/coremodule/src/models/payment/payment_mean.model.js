const mongoose = require("mongoose");

const paymentMeanSchema = new mongoose.Schema(
	{
		label: { type: String, required: true },
		email: { type: String, required: true },
		description: { type: String, required: true },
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

const PaymentMeanModel = mongoose.model("PaymentMean", paymentMeanSchema);

module.exports = PaymentMeanModel;