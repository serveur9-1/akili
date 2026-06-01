const multer = require("multer");
const fs = require("fs");
const { v4: uuidv4 } = require("uuid");

let allDocumentName = {};

function documentName(element, name) {
	allDocumentName = {};
	let data = {
		filename: element,
		name: name,
	};
	allDocumentName = data;
}

function returnAllDocument() {
    return allDocumentName;
}

const storage = multer.diskStorage({
	destination: function (req, file, cb) {
		let dir = "public/import/";
		if (!fs.existsSync(dir)) {
			fs.mkdirSync(dir);
		}
		cb(null, dir);
	},
	filename: function (req, file, cb) {
		console.log("=================file===================");
		console.log(file);
		console.log("====================================");
		let extension = file.mimetype.split("/")[1];
		let nomFichier = "GFA_fichier_" + "_" + Date.now();
		documentName(nomFichier + "." + extension, file.fieldname);
		cb(null, nomFichier + "." + extension);
	},
});

module.exports.isFileValid = async (file) => {
	const type = file.type.split("/").pop();
	const validTypes = [
		"jpg",
		"jpeg",
		"png",
		"webp",
		"mp4",
		"mov",
		"avi",
		"flv",
		"wmv",
		"mpeg",
	];
	if (validTypes.indexOf(type) === -1) {
		return false;
	}
	return true;
};

module.exports.upload = multer({
	storage: storage,
	// limits : {fileSize : 1024 * 1024 * 5}
});

module.exports.DocumentName = returnAllDocument;
