const mongoose = require("mongoose");

const paymentSchema = new mongoose.Schema(
	{
		code: { type: String, required: true },
        idPaymentMode: { type: mongoose.Schema.Types.ObjectId, ref: "PaymentMode" },
		idPaymentMean: { type: mongoose.Schema.Types.ObjectId, ref: "PaymentMean" },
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

const PaymentModel = mongoose.model("Payment", paymentSchema);

module.exports = PaymentModel;