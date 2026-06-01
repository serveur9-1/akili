const { reject, respond } = require("../../helpers");
const mongoose = require("mongoose");
const { hashPassword } = require("../../models/utils/function.utils");
const AvailabilityModel = require("../../models/users/availability.model");
const RoleModel = mongoose.model("Role");
const ProfilModel = mongoose.model("Profil");
const UserModel = mongoose.model("User");
const { sendMail} = require("../../helpers/email");

module.exports.createProfile = async (req, res, next) => {
	let { firstname, lastname ,idRole, type,email ,password} = req.body.data;
	let user = req.user
	
	/*if (idRole === "" || idRole === null || idRole === undefined)
		return reject(res, "Le rôle est obligatoire");*/
	if (firstname === "" || firstname === null || firstname === undefined)
		return reject(res, "le nom est obligatoire");
	if (lastname === "" || lastname === null || lastname === undefined)
		return reject(res, "le prénom est obligatoire");

	//try {
	
		let profile = new ProfilModel();

		profile.idUser = user._id;
		profile.firstname = firstname;
		profile.lastname = lastname;
		profile.idRole = idRole;

		console.log(profile);

		await profile.save();
		if(type ==="admin"){
			await sendMail(email,password,lastname)
			return respond(res,"L'utilisateur a été crée avec succès")
		
		}else if (type ==="marchand"){
			req.profile= profile
			next()
		
		}
		

	/*} catch (error) {
		return reject(res, "Une erreur est survenue pendant la création du profil");
	}*/
};

module.exports.updateProfile = async (req, res, next) => {
	let { id, firstname, username, lastname, email, idCaisse, idRole, idAgence } =
		req.body;

	if (email === "" || email === null || email === undefined)
		return reject(res, "l'email est obligatoire");
	if (idRole === "" || idRole === null || idRole === undefined)
		return reject(res, "Le rôle est obligatoire");
	if (idAgence === "" || idAgence === null || idAgence === undefined)
		return reject(res, "l'agence est obligatoire");
	if (firstname === "" || firstname === null || firstname === undefined)
		return reject(res, "le nom est obligatoire");
	if (lastname === "" || lastname === null || lastname === undefined)
		return reject(res, "le prénom est obligatoire");
	try {
		const updateProfile = await ProfilModel.findOne({
			_id: mongoose.Types.ObjectId(id),
		});
		if (!updateProfile) return reject(res, " Le profile  est introuvable !");

		const userProfil = await UserModel.findOne({
			_id: mongoose.Types.ObjectId(updateProfile?.idUser),
		});

		if (!userProfil || userProfil === null) {
			return res.json({
				status: false,
				message: "L'utilisateur est inconnu ou inexistant",
			});
		}

		userProfil.email = email;
		userProfil.username = username;
		await userProfil.save();

		updateProfile.firstname = firstname;
		updateProfile.lastname = lastname;
		updateProfile.idRole = idRole;
		updateProfile.idAgence = idAgence;
		updateProfile.idCaisse = idCaisse;

		await updateProfile.save();

		return res.json({
			status: true,
			message: "Le profil a été modifié avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la modification du profil"
		);
	}
};

module.exports.getAllProfile = async (req, res, next) => {
	try {
		const profiles = await ProfilModel.find()
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");
		return respond(res, profiles);
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la recuperation des profils"
		);
	}
};



module.exports.getProfileById = async (req, res, next) => {
	const id = req.params.id;
	if (!id || id === "") return reject(res, "l'id est obligatoire");

	try {
		const profil = await ProfilModel.findOne({ _id: id })
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");

		if (profil === null) {
			return res.json({
				status: false,
				message: "Le profil est inconnu ou inexistant",
			});
		}
		return respond(res, profil); 
	} catch (error) {
		console.log(error.message);
		return reject(
			res,
			"une erreur s'est produite pendant la recupération du profil"
		);
	}
};

module.exports.getProfileByUserId = async (req, res, next) => {
	if (!req.params.id || req.params.id === "" || req.params.id === null) {
		return res.json({
			status: false,
			message: "L'identifiant est inconnu ou inexistant",
		});
	}
	try {
		const profil = await ProfilModel.findOne({ idUser: req.params.id })
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");

		if (profil === null) {
			return res.json({
				status: false,
				message: "Le profil est inconnu ou inexistant",
			});
		}
		return res.json({
			status: true,
			data: profil,
		});
	} catch (error) {
		return reject(
			res,
			"une erreur s'est produite pendant la recupération du profil"
		);
	}
};

module.exports.deleteProfil = async (req, res) => {
	try {
		ProfilModel.findByIdAndRemove(req.params.id, (err, doc) => {
			if (!err) {
				return res.json({
					status: true,
					message: "Suppression effectuée avec succes.",
				});
			} else {
				return res.json({
					status: false,
					message: "Une erreur est survenu pendant la suppression",
				});
			}
		});
	} catch (e) {
		return res.json({
			status: false,
			message: "Une erreur est survenue pendant la suppression",
		});
	}
};


module.exports.availableOrUnavailableProfil = async (req, res) =>{
	if (!req.params.id) {
		return res.json({
			status: false,
			message: "L'id du profile est requis.",
		});
	}
	try {
		const profil = await ProfilModel.findOne({ _id: req.params.id });
		const availability = new AvailabilityModel();
		let message = "";
		availability.countDispo =0;
		availability.countIndispo =0;
		if (profil === null) {
			return res.json({
				status: false,
				message: "L'identifiant du profile est inconnu ou inexistant",
			});
		}

		if (profil.isAvaible===true) {
			message = "disponible"
			availability.idProfile = profil.id;
			availability.availableTime = new Date();
			availability.countDispo ++;
		}else{
			message = "indisponible"
			availability.idProfile = profil.id;
			availability.unavailableTime = new Date();
			availability.countIndispo ++;
		}



		profil.isAvaible = !profil.isAvaible;
		await profil.save();
		await availability.save();
		return res.json({
			status: true,
			message: "Vous êtes maitennant "+message,
		});
	} catch (error) {
		console.log("error.message --------- " ,error.message);
		return res.json({
			status: false,
			message: "Une erreur est survenue pendant la modification",
		});
	}

	module.exports.getProfileAvailableByDate = async (req, res) =>{

	}

}