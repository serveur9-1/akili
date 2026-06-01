const mongoose = require("mongoose");

const merchantTypeSchema = new mongoose.Schema(
	{
		label: { type: String, required: true },
		description: { type: String, required: true },
		active: { type: Boolean, default: true },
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

const MerchantTypeModel = mongoose.model("MerchantType", merchantTypeSchema);

module.exports = MerchantTypeModel;
