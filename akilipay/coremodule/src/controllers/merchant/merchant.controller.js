const { respond, reject } = require("../../helpers");
const AddressModel = require("../../models/address/address.model");
const MerchantModel = require("../../models/merchant/merchant.model");
const MerchantTypeModel = require("../../models/merchant/merchant_type.model");
const UserModel = require("../../models/users/users.model");

const { sendMail} = require("../../helpers/email");


function identifiant(){

  var dateObj = new Date();
  var month = dateObj.getUTCMonth() + 1; //months from 1-12
  var day = dateObj.getUTCDate();
  var year = dateObj.getUTCFullYear()
  var heure= dateObj.getHours()         // Return the hour (0-23)
  var millisecond=dateObj.getMilliseconds()  // Return the milliseconds (0-999)
  var minute=dateObj.getMinutes()       // Return the minutes (0-59)
  var second=dateObj.getSeconds()  
  console.log(minute, month,second,day,heure,year,millisecond)

  var iden =minute+ month +second+day+heure+year+millisecond
  console.log(iden)
  return iden
}
module.exports.createMerchant = async (req, res) => {
  const  {
        code,
        name,
		    merchantId,
        idUser,
        idMerchantType,
      //  idAddress
      email,
      password,
      lastname
	} = req.body.data

  let user = req.user
  let profile = req.profile

	/*if (code === "" || code == undefined || code == null)
		return reject(res, "Le code ne dois pas être vide");
    if (name === "" || name == undefined || name == null)
        return reject(res, "Le nom ne dois pas être vide");
    if (merchantId === "" || merchantId == undefined || merchantId == null)
        return reject(res, "L'id du marchand ne dois pas être vide");
    if (idUser === "" || idUser == undefined || idUser == null)
        return reject(res, "L'id utilisateur du marchand ne dois pas être vide");*/
    if (idMerchantType === "" || idMerchantType == undefined || idMerchantType == null)
        return reject(res, "L'id  du type marchand ne dois pas être vide");
   /* if (idAddress === "" || idAddress == undefined || idAddress == null)
        return reject(res, "L'id de l'address du marchand ne dois pas être vide");
*/
   // try {

        let merchant = new MerchantModel();
    //    merchant.code = code;
      //  merchant.name = name;
        merchant.merchantId = identifiant() ;
        merchant.idUser = user._id;
        merchant.idMerchantType = idMerchantType;
       // merchant.idAddress = idAddress;
	    	await merchant.save();

        await sendMail(email,password,lastname)
        return respond(res , merchant, "Le marchand crée avec succès")

     // req.merchant=merchant
    // next()
	/*} catch (error) {
		console.log(error.message);
        return reject(res, "Une erreur est survenue pendant l'enregistrement du marchand");
	}*/
}

module.exports.updateMerchant = async (req, res) => {
    const  {
        id,
        code,
        name,
		    merchantId,
        idUser,
        idMerchantType,
        idAddress
	} = req.body

	if (code === "" || code == undefined || code == null)
		return reject(res, "Le code ne dois pas être vide");
    if (name === "" || name == undefined || name == null)
        return reject(res, "Le nom ne dois pas être vide");
    if (merchantId === "" || merchantId == undefined || merchantId == null)
        return reject(res, "L'id du marchand ne dois pas être vide");
    if (idUser === "" || idUser == undefined || idUser == null)
        return reject(res, "L'id utilisateur du marchand ne dois pas être vide");
    if (idMerchantType === "" || idMerchantType == undefined || idMerchantType == null)
        return reject(res, "L'id  du type marchand ne dois pas être vide");
    if (idAddress === "" || idAddress == undefined || idAddress == null)
        return reject(res, "L'id de l'address du marchand ne dois pas être vide");

    try {
        	let merchant = await MerchantModel.findOne({_id: mongoose.Types.ObjectId(id)});
            if (!merchant) 
                return reject(res, "Le Type marchand est inconnu ou inexistante");
              
            
              const user = await UserModel.findOne({_id: mongoose.Types.ObjectId(idUser)});
              if (!user) 
                return reject(res, "Le user est inconnu ou inexistante");

              const merchantType = await MerchantTypeModel.findOne({_id: mongoose.Types.ObjectId(idMerchantType)});
              if (!merchantType) 
                return reject(res, "Le type marchand est inconnu ou inexistante");
                

              const address = await AddressModel.findOne({_id: mongoose.Types.ObjectId(idAddress)});
              if (!address) 
                 return reject(res, "L' address est inconnu ou inexistante");
               
                merchant.code = code;
                merchant.name = name;
                merchant.merchantId = merchantId;
                merchant.idUser = idUser;
                merchant.idMerchantType = idMerchantType;
                merchant.idAddress = idAddress;
              await merchant.save();
              return respond(res, "Le marchand modifié avec succès", merchant)
    } catch (error) {
        console.log(error.message);
        return reject(res, "Une erreur est survenue pendant la modification du marchand")
    }
}

module.exports.getAllMerchant = async (req, res) => {
    try {
        const merchants = await MerchantModel.find()
                                .populate('idUser')
                                .populate('idMerchantType')
                                .populate('idAddress');
        return respond(res,"", merchants);
      } catch (error) {
        console.log(error.message);
        return reject(res,"Une erreur s'est produite lors de la recupération des marchants");
      }
}

module.exports.getMerchantById = async (req, res) => {
    try {
        const merchant = await MerchantModel.findOne({ _id: req.params.id })
                                            .populate('idUser')
                                            .populate('idMerchantType')
                                            .populate('idAddress');
        if (!merchant)
            return reject(res, "L'identifiant du marchant est inconnu ou inexistant");
        return respond(res,"", merchant); 
      } catch (error) {
        console.log(error.message);
        return reject(res,"Une erreur s'est produite lors de la recupération du marchant");
      }
}

module.exports.deleteMerchantById = async (req, res) => {
    try {
        MerchantModel.findByIdAndRemove(req.params.id, (err, doc) => {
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
}

module.exports.activeOrDesactiveMerchant = async (req, res, next) => {
    const id = req.params.id;
    if (id === "" || !id || id == null)
      return reject(res, "L'identifiant du marchand est obligatoire");
    try {
      const merchant = await MerchantModel.findOne({ id });
  
      if (merchant === null)
        return reject(res, "Le marchand est inconnue ou inexistante");
  
        merchant.status = !merchant.status;
      await merchant.save();
      return respond( res,"Le marchand  a été modifier avec succès",  merchant);
    } catch (error) {
      console.log(error.message);
      return reject(
        res,
        "Une erreur s'est produite lors de l'activation ou la désactivation du marchand"
      );
    }
};

  module.exports.getAllMarchandByStatus = async (req, res, next) => {
    const active =
      req.params.status.toLocaleUpperCase() == "ACTIVATE"
        ? true
        : req.params.status.toLocaleUpperCase() == "DESACTIVATE"
        ? false
        : null;
  
    if (active === null)
        return reject(res,"Le statut demandé est inconnu ou inexistant");

    try {
      const merchant = await MerchantModel.find({ active });
  
      return respond(res,"", merchant);
    } catch (error) {
      return reject(res,"Une erreur s'est produite pendant la recupération des types marchands");
    }
};