const mongoose = require("mongoose");
const jwt = require("jsonwebtoken");
const crypto = require("crypto");
const bcrypt = require('bcrypt');

const userSchema = new mongoose.Schema(
	{
		username: { type: String },
		email: { type: String },
		password: { required: true, type: String },
		token: { type: String },
		status: { type: Boolean, default: false },
		firstConnection: {
			type: Boolean,
			default: true,
		},
		type: {
			type: String,
			enum: ["SUPER_ADMIN", "ADMIN", "EMPLOYER", "CLIENT", "NOT_CLIENT"],
			default: "SUPER_ADMIN",
		},
	},
	{ 
		timestamps: true,
		toJSON: {
			transform(doc, ret){
				delete ret.password;
				delete ret.__v;
			}
		},
	 }
);

userSchema.methods.verifyPassword = function (password) {
    return bcrypt.compareSync(password, this.password);
};

userSchema.methods.generateJwt = function () {
	const xsrfToken = crypto.randomBytes(64).toString("hex");
	return jwt.sign(
		{
			_id: this._id,
			username: this.username,
			email: this.email,
			password: this.password,
			status: this.status,
			type: this.type,
			xsrfToken,
		},
		process.env.JWT_SECRET,
		{
			expiresIn: process.env.JWT_EXP,
		}
	);
};

userSchema.methods.generateRefJwt = function () {
	const xsrfToken = crypto.randomBytes(64).toString("hex");
	return jwt.sign(
		{
			_id: this._id,
			username: this.username,
			email: this.email,
			password: this.password,
			status: this.status,
			type: this.type,
			xsrfToken,
		},
		process.env.JWT_SECRET_REF,
		{
			expiresIn: process.env.JWT_EXP_REF,
		}
	);
};

const UserModel = mongoose.model("User", userSchema);

module.exports = UserModel;
