const mongoose = require("mongoose");
const { reject } = require("../../helpers");
const AccountModel = mongoose.model("Account");

module.exports.createAccount = async (req, res) => {
	const { type, idClient, numAccount } = req.body;

	if (type === "" || type == undefined || type == null)
		return reject(res, "le type du compte est obligatoire");
	if (idClient === "" || idClient == undefined || idClient == null)
		return reject(res, "l'identifiant du client est obligatoire");
	if (numAccount === "" || numAccount == undefined || numAccount == null)
		return reject(res, "le numéro de compte est obligatoire");

	try {
		const isAccountExist = await AccountModel.findOne({
			idClient,
			type: type.toLocaleUpperCase(),
		});
		if (isAccountExist) {
			return res.json({
				status: false,
				message: "Ce utilisateur a déjà un compte de ce type",
		});
		}
		req.body.type = type.toLocaleUpperCase();
		const newAccount = new AccountModel({ ...req.body });
		newAccount.save();

		return res.json({
			status: true,
			message: "Le compte a été crée avec succès",
		});
	} catch (error) {
		return res.json({
			status: false,
			message: "Une erreur s'est produite lors de la création du compte",
		});
	}
};

module.exports.updateAccount = async (req, res) => {
	const { type, id, numAccount } = req.body;

	if (type === "" || type == undefined || type == null)
		return reject(res, "le type du compte est obligatoire");
	if (numAccount === "" || numAccount == undefined || numAccount == null)
		return reject(res, "le numéro de compte est obligatoire");

	try {
		const isAccountExist = await AccountModel.findOne({ _id: id });
		if (!isAccountExist || isAccountExist === null) {
			return res.json({
				status: false,
				message: "Compte inconnu ou inexistant",
			});
		}
		isAccountExist.type = type.toLocaleUpperCase();
		isAccountExist.numAccount = numAccount;
		isAccountExist.save();
		return res.json({
			status: true,
			message: "Le compte a été modifié avec succès",
		});
	} catch (error) {
		return res.json({
			status: false,
			message: "Une erreur s'est produite lors de la modification du compte",
		});
	}
};

module.exports.getAccountById = async (req, res) => {
	const _id = req.params.id;

	if (!id || id === "")
		return reject(res, "L'identifiant du compte est obligatoire");

	try {
		const account = await AccountModel.findOne({ _id });

		if (!account || account === null)
			return reject(res, "Le compte est inconnu ou inexistant");

		return res.json({
			status: true,
			data: account,
		});
	} catch (error) {
		return res.json({
			status: false,
			message: "Une erreur s'est produite lors de la recupération du compte",
		});
	}
};

module.exports.getAccountByClientID = async (req, res) => {
	const id = req.params.id;

	if (!id || id === "")
		return reject(res, "L'identifiant du client est obligatoire");

	try {
		const account = await AccountModel.find({ idClient: id });

		return res.json({
			status: true,
			data: account,
		});
	} catch (error) {
		return res.json({
			status: false,
			message: "Une erreur s'est produite lors de la recupération du compte",
		});
	}
};

module.exports.activeOrDesactiveAccount = async (req, res, next) => {
	const id = req.params.id;
	if (id === "" || !id || id == null)
		return reject(res, "l'identifiant du compte est vide ou inexistant");
	try {
		const account = await AccountModel.findOne({
			_id: mongoose.Types.ObjectId(req.params.id),
		});

		if (!account || account === null) {
			return reject(res, "Le compte est introuvable");
		}
		account.status = !account.status;
		await account.save();
		return respond(res, account);
	} catch (error) {
		return reject(
			res,
			"Une erreur s'est produite pendant le changement du statut du compte"
		);
	}
};
