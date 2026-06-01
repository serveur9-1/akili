const mongoose = require("mongoose");

const transactionSchema = new mongoose.Schema(
	{
		reference: { type: String, required: true },
		amount: { type: String, required: true },
		country: { type: String },
		currency: { type: String, required: true },
		motif: { type: String, required: true },
		language: { type: String, required: true },
		paymentNumber: { type: String, required: true },
		token: { type: String},
		redirectionToken: { type: String, required: true },
        idServiceMerchand: { type: mongoose.Schema.Types.ObjectId, ref: "ServiceMerchant" },
		PaymentMean: {  type: String },
		PaymentMode: {  type: String },
		callbackUrl: { type: String },
		returnUrl: { type: String },
		cancelUrl: { type: String },
		status: {
			type: String,
			enum: ["DONE", "WAIT", "INIT", "FAIL", "BLOC"],
            default: "INIT"
		},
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

const TransactionModel = mongoose.model("Transaction", transactionSchema);

module.exports = TransactionModel;