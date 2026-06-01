const { reject, respond } = require("../../helpers");
const mongoose = require("mongoose");
const {
	generateJwt,
	hashPassword,
	verifyPassword,
} = require("../../models/utils/function.utils");
const emailsGenerator = require("email-generator");
const nameGenerator = require("node-random-name");
const { AccountGenerator, Generator } = require("../../helpers/generator");
const ClientModel = mongoose.model("Client");
const UserModel = mongoose.model("User");
const AccountModel = mongoose.model("Account");

module.exports.generateClient = async (req, res) => {
	try {
		const nbClient = parseInt(req.params.nbr);
		for (let i = 0; i < nbClient; i++) {
			let newUser = new UserModel();
			let newClient = new ClientModel();
			let Account = new AccountModel();

			newClient.idUser = newUser._id;
			Account.idClient = newClient._id;
			Account.numAccount = await AccountGenerator.generateClientAccountNumber();
			Account.type = await Generator.switchOnStringArrayData([
				"COURANT",
				"EPARGNE",
			]);
			await Account.save();

			newUser.email = emailsGenerator.generateEmail().slice(1, -1);
			newUser.password = hashPassword("123");
			newUser.type = "CLIENT";
			await newUser.save();

			newClient.firstname = nameGenerator({ first: true });
			newClient.lastname = nameGenerator({ last: true });
			newClient.gender = await Generator.switchOnStringArrayData([
				"Masculin",
				"Feminin",
			]);
			await newClient.save();
		}
		const data = await ClientModel.find();
		return res.json({
			status: true,
			data: data,
		});
	} catch (error) {
		return res.json({
			status: false,
			message: error.message,
		});
	}
};

module.exports.createClient = async (req, res, next) => {
	let {
		firstname,
		lastname,
		contact,
		email,
		segment,
		domicile,
		gender,
		dayOfBirth,
	} = req.body;

	if (firstname === "" || firstname == undefined || firstname == null)
		return reject(res, "le nom est vide");
	if (lastname === "" || lastname == undefined || lastname == null)
		return reject(res, "le prenom est vide");
	if (contact === "" || contact == undefined || contact == null)
		return reject(res, "le contact est vide");
	if (email === "" || email == undefined || email == null)
		return reject(res, "l'email est vide");
	if (dayOfBirth === "" || dayOfBirth == undefined || dayOfBirth == null)
		return reject(res, "la date de naissance est vide");
	if (gender === "" || gender == undefined || gender == null)
		return reject(res, "Choisissez votre genre");

	try {
		let User = new UserModel();
		let Account = new AccountModel();
		let Client = new ClientModel();

		Client.idUser = User._id;
		Account.idClient = Client._id;
		Account.numAccount = await AccountGenerator.generateClientAccountNumber();
		Account.type = await Generator.switchOnStringArrayData([
			"COURANT",
			"EPARGNE",
		]);
		await Account.save();

		User.email = email;
		User.password = hashPassword("123");
		User.type = "CLIENT";
		await User.save();

		Client.firstname = firstname;
		Client.lastname = lastname;
		Client.domicile = domicile;
		Client.contact = contact;
		Client.segment = segment;
		Client.domicile = domicile;
		Client.gender = gender;
		Client.dayOfBirth = dayOfBirth;

		console.log(Client);

		await Client.save();

		return res.json({
			status: true,
			message: "Le client a été crée avec succès",
		});
	} catch (error) {
		return res.json({
			status: false,
			message: "Une erreur est survenue lors de la création de l'utilisateur",
		});
	}
};

module.exports.updateClient = async (req, res, next) => {
	let {
		id,
		firstname,
		lastname,
		email,
		contact,
		segment,
		domicile,
		gender,
		dayOfBirth,
	} = req.body;
	try {
		const client = await ClientModel.findOne({
			_id: mongoose.Types.ObjectId(id),
		});
		if (!client || client === null)
			return reject(res, " Le client  est introuvable !");

		const user = await UserModel.findOne({
			_id: mongoose.Types.ObjectId(client?.idUser),
		});

		if (!user || user === null) {
			return res.json({
				status: false,
				message: "Le client est inconnu ou inexistant",
			});
		}

		user.email = email;
		await user.save();

		client.firstname = firstname;
		client.lastname = lastname;
		client.contact = contact;
		client.segment = segment;
		client.domicile = domicile;
		client.dayOfBirth = dayOfBirth;
		client.gender = gender;

		await client.save();

		return res.json({
			status: true,
			message: "Le client a été modifié avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la modification du client"
		);
	}
};

module.exports.getAllClient = async (req, res, next) => {
	try {
		const clients = await ClientModel.find().populate("idUser");
		return respond(res, clients);
	} catch (error) {
		return reject(res, "une erreur s'est produite");
	}
};

module.exports.getClientById = async (req, res, next) => {
	const id = req.params.id;
	if (id === "" || !id) return reject(res, "l'id est vide ou inexistant");
	try {
		const client = await ClientModel.findOne({ _id: id }).populate("idUser");
		return respond(res, client);
	} catch (error) {
		return reject(res, "une erreur s'est produite");
	}
};

module.exports.getClientByUserId = async (req, res, next) => {
	if (!req.params.id || req.params.id === "" || req.params.id === null) {
		return res.json({
			status: false,
			message: "L'identifiant est inconnu ou inexistant",
		});
	}
	try {
		const client = await ClientModel.findOne({
			idUser: req.params.id,
		}).populate("idUser");

		if (!client || client === null) {
			return res.json({
				status: false,
				message: "Le client est inconnu ou inexistant",
			});
		}
		return res.json({
			status: true,
			data: client,
		});
	} catch (error) {
		return reject(
			res,
			"une erreur s'est produite pendant la recupération du client"
		);
	}
};

module.exports.deleteClient = async (req, res, next) => {
	try {
		ClientModel.findByIdAndRemove(req.params.id, (err, doc) => {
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
