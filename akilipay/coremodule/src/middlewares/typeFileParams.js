const { upload } = require("./upload");

//Load single File
module.exports.operateurFiles = upload.single("operateur_img");
module.exports.mediaFiles = upload.single("media_img");
