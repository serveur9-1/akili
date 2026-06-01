const mongoose = require("mongoose");

const transactionSchema = new mongoose.Schema(
	{
		code: { type: String, required: true },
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

const TransactionModel = mongoose.model("Application", transactionSchema);

module.exports = TransactionModel;