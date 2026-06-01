const mongoose = require("mongoose");
/* const DEMANDEOUVERTURECOMPTE = mongoose.model("DemandeCompteClient");
 */
const Account = mongoose.model("Account");
const Ticket = mongoose.model("Ticket");

function getRandomInt(max) {
	return Math.floor(Math.random() * Math.floor(max));
}

/* verifyDemandeCompteClient = async (reference) => {
	let resultat = false;
	try {
		let demande = await DEMANDEOUVERTURECOMPTE.findOne({
			reference: reference,
		});
		resultat = demande ? true : false;
		return resultat;
	} catch (error) {
		return false;
	}
}; */

/* const generateClientDemandeCompteReference = async () => {
	let now = moment().format();
	let day = now.split("T")[0].split("-")[2];

	let reference =
		"DMD" +
		"-" +
		"CC" +
		"-" +
		day +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"-" +
		getRandomInt(9) +
		getRandomInt(9) +
		getRandomInt(9) +
		getRandomInt(9);

	let _reference = reference.toString();
	let agent = await DEMANDEOUVERTURECOMPTE.findOne({ reference: _reference });
	if (agent === null) {
		return _reference;
	}
	if (agent !== null) {
		generateClientDemandeCompteReference();
	}
}; */

const generateClientAccountNumber = async () => {
	let compte =
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9);

	let _compte = compte.toString();
	let compte_client = await Account.findOne({ numAccount: _compte });
	if (compte_client === null) {
		return _compte;
	}
	if (compte_client !== null) {
		generateClientAccountNumber();
	}
};

const generateCodeBanque = async () => {
	let compte =
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9);
	return compte;
};

const generateCodeGuichet = async () => {
	let compte =
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9);
	return compte;
};

const generateIban = async () => {
	let compte =
		"CI" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		" " +
		"CI" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		" " +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		" " +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		" " +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		" " +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9) +
		"" +
		getRandomInt(9);
	return compte;
};

const generateCodeKeyRib = async () => {
	let compte = getRandomInt(9) + "" + getRandomInt(9);
	return compte;
};

const switchOnStringArrayData = (array) => {
	return array[getRandomInt(array.length)];
};

async function calculDistance(lat1, lon1, lat2, lon2) {
	const R = 6371e3; // metres
	const φ1 = (lat1 * Math.PI) / 180; // φ, λ in radians
	const φ2 = (lat2 * Math.PI) / 180;
	const Δφ = ((lat2 - lat1) * Math.PI) / 180;
	const Δλ = ((lon2 - lon1) * Math.PI) / 180;

	const a =
		Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
		Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
	const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

	const d = R * c; // in metres
	return d;
}

async function generateTicketRef(code, date) {
	const dateNow = new Date();
	
	const dataReview =
		dateNow.getFullYear() +
		"-" +
		((dateNow.getMonth() + 1) < 10
			? "0" + (dateNow.getMonth() + 1)
			: (dateNow.getMonth() + 1)) +
		"-" +
		("0" + dateNow.getDate());

	const dateSpl =
		date.getFullYear() +
		"-" +
		((date.getMonth() + 1) < 10
			? "0" + (date.getMonth() + 1)
			: (date.getMonth() + 1)) +
		"-" +
		("0" + date.getDate());

	date = dateSpl;

	if (date != dataReview) {
		return false;
	}

	const allTicket = await Ticket.find({ statusValidation: "EN COURS" });
	let tickets = [];
	
	allTicket.forEach((el) => {
		if (JSON.stringify(el.createdAt).includes(dataReview)) {
			tickets.push(el);
		}
	});

	let refTable = [];

	tickets.forEach((el) => {
		const data = el?.reference?.substring(0, 3);
		refTable.push(data);
	});

	let ref = code + (refTable.length < 9 ? ("0" + (refTable.length + 1)) : (refTable.length + 1));
	
	return ref;
}

module.exports.AccountGenerator = {
	generateCodeKeyRib,
	generateClientAccountNumber,
	generateCodeBanque,
	generateCodeGuichet,
	generateIban,
};

module.exports.Generator = {
	switchOnStringArrayData,
	calculDistance,
	generateTicketRef,
};
