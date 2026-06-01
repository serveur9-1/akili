const mongoose = require("mongoose");

const subscriptionSchema = new mongoose.Schema(
	{
		name: { type: String, required: true },
		desciption: { type: String, required: true },
        idMerchant: { type: mongoose.Schema.Types.ObjectId, ref: "Merchant" },
        idMerchantService: { type: mongoose.Schema.Types.ObjectId, ref: "MerchantService" },
        idApplication: { type: mongoose.Schema.Types.ObjectId, ref: "Application" },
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

const SubscriptionModel = mongoose.model("Subscription", subscriptionSchema);

module.exports = SubscriptionModel;