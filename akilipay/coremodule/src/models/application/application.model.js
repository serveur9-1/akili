const mongoose = require("mongoose");

const applicationSchema = new mongoose.Schema(
	{
		name: { type: String, required: true },
		description: { type: String },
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

const ApplicationModel = mongoose.model("Application", applicationSchema);

module.exports = ApplicationModel;