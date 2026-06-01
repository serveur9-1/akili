const mongoose = require("mongoose");

const transactionOrangeSchema = new mongoose.Schema(
	{
		action: { type: String, required: true },
		idUSer: { type: String, required: true },
		actionStatus: { type: String,}
		
	},
	{ 
		timestamps: true,
		
	}
);

 mongoose.model("transactionOrangeCi", transactionOrangeSchema);

