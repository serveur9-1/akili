const mongoose = require("mongoose");

const paymentModeSchema = new mongoose.Schema(
	{
		label: { type: String, required: true },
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

const PaymentModeModel = mongoose.model("PaymentMode", paymentModeSchema);

module.exports = PaymentModeModel;