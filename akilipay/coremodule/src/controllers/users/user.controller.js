const { reject, respond } = require("../../helpers");

const { sendMail} = require("../../helpers/email");


const { validator } = require("../../helpers/validator");
const mongoose = require("mongoose");
const passport = require("passport");
const bcrypt = require("bcrypt");

const {
	generateJwt,
	hashPassword,
	verifyPassword,
} = require("../../models/utils/function.utils");
const RoleModel = mongoose.model("Role");
const UserModel = mongoose.model("User");
const Profil = mongoose.model("Profil");
const Client = mongoose.model("Client");

module.exports.authenticate = async (req, res, next) => {
	console.log(req.body);
	// call for passport authentication
	passport.authenticate("local", async (err, user, info) => {
		// error from passport middleware
		// console.log(user)
		if (err) return res.status(200).json(err);
		// registered user
		else if (user && user.firstConnection === true)
			return res.status(200).json({
				status: true,
				data: user,
				firstConnection: user.firstConnection,
			});
		else if (user && user.firstConnection === false) {
			let userInfo;
			if (user?.type === "EMPLOYER") {
				userInfo = await Profil.findOne({ idUser: user?._id })
					.populate("idRole")
					.populate("idAgence");
			} else if (user?.type === "CLIENT") {
				userInfo = await Client.findOne({ idUser: user?._id });
			}
			return res.status(200).json({
				status: true,
				data: user,
				userInfo: userInfo ? { ...userInfo?._doc } : {},
				firstConnection: user.firstConnection,
				token: user.generateJwt(),
				refreshToken: user.generateRefJwt(),
			});
		}

		// unknown user or wrong password
		else return res.status(200).json(info);
	})(req, res, next);
};

module.exports.logout = async (req, res) => {
	console.log("=================session before destroy===================");
	console.log(req.session);
	console.log("===============end session=====================");
	try {
		req.session.destroy((err) => {
			console.log(
				"==============error to deconecte user======================"
			);
			console.log(err);
			console.log("====================================");
			if (err)
				return res.json({
					status: false,
					message:
						"Une erreur est survenue pendant la déconnexion de l'utilisateur",
				});

			return res.json({
				status: true,
				message: "Utilisateur déconnecté",
			});
		});

		console.log("=================session after destroy===================");
		console.log(req.session);
		console.log("===============end session=====================");
	} catch (error) {
		console.log("==============error to deconecte user======================");
		console.log(error.message);
		console.log("====================================");
		return res.json({
			status: false,
			message:
				"Une erreur est survenue pendant la déconnexion de l'utilisateur",
		});
	}
};

module.exports.refreshToken = async (req, res, next) => {
	console.log(req.body.refreshToken);
	if (req.body.refreshToken) {
		const decoded = jwt.verify(
			req.body.refreshToken,
			process.env.JWT_SECRET_REF
		);

		const token = await generateAccessToken(
			decoded.username,
			decoded.email,
			decoded.type
		);
		console.log(token);
		req.content = {
			username: decoded.username,
			email: decoded.email,
			type: decoded.type,
		};
		req.token = token;

		return res.status(200).json({ token: token });
	} else {
		return res.status(401).send("Can't refresh. Invalid Token");
	}
};

async function generateAccessToken(username, email, type) {
	return jwt.sign(
		{ username: username, email: email, type: type },
		process.env.JWT_SECRET,
		{
			expiresIn: process.env.JWT_EXP,
		}
	);
}

function gen_username(type){

	var dateObj = new Date();
	var month = dateObj.getUTCMonth() + 1; //months from 1-12
	var day = dateObj.getUTCDate();
	var year = dateObj.getUTCFullYear()
	var heure= dateObj.getHours()         // Return the hour (0-23)
	var millisecond=dateObj.getMilliseconds()  // Return the milliseconds (0-999)
	var minute=dateObj.getMinutes()       // Return the minutes (0-59)
	var second=dateObj.getSeconds()  
	console.log(minute, month,second,day,heure,year,millisecond)
  
	
	if(type==="admin"){
		var iden ="akili"+minute+ month+second+day+heure+year+millisecond
	}else if ("merchand"){
		var iden ="aki_md"+minute+ month+second+day+heure+year+millisecond
	}
	return iden
  }

module.exports.createUser = async (req, res, next) => {
	let {email, password, type } = req.body.data;
	//console.log(req.body )
	/*if (username === "" || username == undefined || username == null)
		return reject(res, "le username est obligatoire");*/
	if (email === "" || email == undefined || email == null)return reject(res, "l'email est obligatoire");
	if (type === "" || type == undefined || type == null)return reject(res, "le profil est obligatoire");
	
	if (password === "" || password == undefined || password == null)return reject(res, "le mot de password est obligatoire");
	/*if (
		conf_password === "" ||
		conf_password == undefined ||
		conf_password == null
	)
		return reject(res, "Confirmez le mot de password");
	if (password !== conf_password)
		return reject(res, " Verifiez les mots de passe");*/
	//try {
		let user = new UserModel();

		user.username = gen_username(type);
		user.email = email;
		user.type = type;
		user.password = hashPassword(password);
		
		await user.save();

		/*return res.json({
			status: true,
			message: "L'utilisateur a été crée avec succès",
		});*/
		req.user=user
		console.log(user)
		next()
	/*} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la création de lutilisateur"
		);
	}*/
};




module.exports.getAllUsers = async (req, res, next) => {
	try {
		const user = await UserModel.find();
		delete res.password;
		return respond(res, user);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la recupération des utilisateurs"
		);
	}
};

module.exports.getUserById = async (req, res, next) => {
	const id = req.params.id;
	if (id === "" || !id || id == null)
		return reject(res, "l'id est obligatoire ou inexistant");
	try {
		const user = await UserModel.findOne({ _id: id });
		if (user === null) {
			return reject(res, "L'utilisateur est introuvable");
		}
		delete user.password;
		return respond(res, user);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la recupération de l'utilisateur"
		);
	}
};

module.exports.activeOrDesactiveUser = async (req, res, next) => {
	const id = req.params.id;
	if (id === "" || !id || id == null)
		return reject(res, "l'id est obligatoire ou inexistant");
	try {
		const user = await UserModel.findOne({
			_id: mongoose.Types.ObjectId(req.params.id),
		});
		console.log(user);

		if (user === null) {
			return reject(res, "L'utilisateur est introuvable");
		}
		user.status = !user.status;
		await user.save();
		return respond(res, user);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant le changement du statut de l'utilisateur"
		);
	}
};

module.exports.changeUsername = async (req, res, next) => {
	const { id, username } = req.body;

	if (username === "" || username == undefined || username == null)
		return reject(res, "le username est obligatoire");

	if (id === "" || id == undefined || id == null)
		return reject(res, "l'identifiant est obligatoire");

	console.log(req.body);

	try {
		const user = await UserModel.findOne({ _id: mongoose.Types.ObjectId(id) });
		console.log(user.username);

		if (user === null) {
			return reject(res, "L'utilisateur est introuvable");
		}
		user.username = username;
		await user.save();
		return res.json({
			status: true,
			message: "Le username a été modifié avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la modification du username"
		);
	}
};

module.exports.changePassword = async (req, res, next) => {
	const { email, last_password, new_password, conf_password } = req.body;

	if (email === "" || email == undefined || email == null)
		return reject(res, "email est obligatoire");
	if (validator.isMail(email) == false) return reject(res, "l'email incorrect");
	if (
		last_password === "" ||
		last_password == undefined ||
		last_password == null
	)
		return reject(res, "le password est obligatoire");
	if (new_password === "" || new_password == undefined || new_password == null)
		return reject(res, "le nouveau password est obligatoire");
	if (
		conf_password === "" ||
		conf_password == undefined ||
		conf_password == null
	)
		return reject(res, "le password de confirmation est obligatoire");
	if (new_password !== conf_password) {
		return reject(res, "les mots de passe ne correspondent pas");
	}
	console.log(req.body);

	try {
		const user = await UserModel.findOne({ email });

		if (user === null) {
			return reject(res, "L'utilisateur est introuvable");
		}
		console.log("user.password", user.password);
		console.log("new_password", new_password);

		let verifPass = await bcrypt.compare(last_password, user?.password);
		if (verifPass === false)
			return res.json({
				status: false,
				message: "L'ancien mot de passe est incorrect",
			});

		user.password = hashPassword(new_password);
		console.log(user);
		await user.save();
		return res.json({
			status: true,
			message: "Le mot de pass a été modifié avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la modification du mot de passe"
		);
	}
};

module.exports.updatePasswordInFirstConnection = async (req, res, next) => {
	const { email, last_password, new_password, conf_password } = req.body;
	console.log("===============body=====================");
	console.log(req.body);
	console.log("================end body====================");
	if (email === "" || email == undefined || email == null)
		return res.json({
			status: false,
			message: "L'email est obligatoire",
		});
	if (new_password === "" || new_password == undefined || new_password == null)
		return res.json({
			status: false,
			message: "Le nouveau mot de passe est obligatoire",
		});
	if (
		last_password === "" ||
		last_password == undefined ||
		last_password == null
	)
		return res.json({
			status: false,
			message: "L'ancien mot de passe est obligatoire",
		});
	if (
		conf_password === "" ||
		conf_password == undefined ||
		conf_password == null
	)
		return res.json({
			status: false,
			message: "La confirmation du mot de passe est obligatoire",
		});
	if (new_password !== conf_password)
		return res.json({
			status: false,
			message: "Les deux mots de passe sont différent",
		});
	try {
		let user = await UserModel.findOne({ email });
		console.log(user);

		if (user === null)
			return res.json({
				status: false,
				message: "L'utilisateur est inexistant",
			});

		let verifLastPass = await bcrypt.compare(last_password, user?.password);
		if (verifLastPass === false)
			return res.json({
				status: false,
				message: "L'ancien mot de passe est incorrect",
			});

		let verifNewPass = await bcrypt.compare(new_password, user?.password);
		if (verifNewPass === true)
			return res.json({
				status: false,
				message: "L'ancien mot de passe est identique au nouveau mot de passe",
			});

			

		user.password = hashPassword(new_password);
		user.firstConnection = false;
		user.status = true;
		await user.save();

		return res.json({
			status: true,
			message: "Le mot de passe a été modifier avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la modification du mot de passe"
		);
	}
};

module.exports.getAllUsersByStatus = async (req, res, next) => {
	const status =
		req.params.status.toLocaleUpperCase() == "ACTIVATE"
			? true
			: req.params.status.toLocaleUpperCase() == "DESACTIVATE"
			? false
			: null;

	if (status === null)
		return res.json({
			status: false,
			message: "Le statut demandé est inconnu ou inexistant",
		});

	try {
		const users = await UserModel.find({ status });

		return respond(res, users);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la recupération des utilisateurs"
		);
	}
};

module.exports.getAllUsersByType = async (req, res, next) => {
	try {
		const type = req.params.type.toLocaleUpperCase();
		const users = await UserModel.find({ type: type });

		return respond(res, users);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la recupération des utilisateurs"
		);
	}
};

//Role controller
module.exports.getAllRoleByStatus = async (req, res, next) => {
	const status =
		req.params.status.toLocaleUpperCase() === "ACTIVATE"
			? true
			: req.params.status.toLocaleUpperCase() === "DESACTIVATE"
			? false
			: null;
	if (status === null)
		return res.json({
			status: false,
			message: "Le statut demandé est inconnu ou inexistant",
		});

	try {
		const users = await RoleModel.find({ status });

		return respond(res, users);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant la recupération des rôles"
		);
	}
};

module.exports.getRoleById = async (req, res, next) => {
	try {
		var id = req.params.id;
		if (id === "" || !id)
			return reject(res, "l'id est obligatoire ou inexistant");
		var data = await RoleModel.findOne({ _id: id });
		return respond(res, data);
	} catch (error) {
		return reject(res, "une erreur s'est produite");
	}
};

module.exports.getAllRoles = async (req, res, next) => {
	try {
		var data = await RoleModel.find();
		return respond(res, data);
	} catch (error) {
		return reject(res, "une erreur s'est produite");
	}
};

module.exports.createRole = async (req, res, next) => {
	const { name } = req.body;

	if (name === "" || name == undefined || name == null)
		return reject(res, "le name est obligatoire");

	try {
		const role = new RoleModel({ ...req.body });
		await role.save();
		return respond(res, role);
	} catch (error) {
		return reject(res, error.message);
	}
};

module.exports.updateRole = async (req, res, next) => {
	const { name, id } = req.body;

	if (name === "" || name == undefined || name == null)
		return reject(res, "le name est obligatoire");
	if (id === "" || id == undefined || id == null)
		return reject(res, "l'identifiant est obligatoire");

	try {
		const role = await RoleModel.findOne({ _id: id });
		if (role === null) return reject(res, "le rôle est introuvale");
		role.name = name;
		await role.save();
		return res.json({
			status: true,
			message: "Le rôle a été modifié avec succès",
		});
	} catch (error) {
		return reject(res, error.message);
	}
};
