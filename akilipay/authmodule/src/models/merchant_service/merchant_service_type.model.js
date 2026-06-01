const mongoose = require("mongoose");

const merchantServiceTypeSchema = new mongoose.Schema(
	{
		name: { type: String, required: true },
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

const MerchantServiceTypeModel = mongoose.model("MerchantServiceType", merchantServiceTypeSchema);

module.exports = MerchantServiceTypeModel;