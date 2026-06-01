const { respond, reject } = require("../../helpers");
const MerchantTypeModel = require("../../models/merchant/merchant_type.model");


module.exports.createMerchantType = async (req, res) => {
  const  {
		label,
		description
	} = req.body

	if (label === "" || label == undefined || label == null)
		return reject(res, "Le libélle ne dois pas être vide");

    try {
        let merchantType = new MerchantTypeModel();
		merchantType.label = label;
		merchantType.description = description;
		await merchantType.save();
    return respond(res, "Le type marchand crée avec succès", merchantType)

	} catch (error) {
		console.log(error.message);
        return reject(res, "Une erreur est survenue pendant l'enregistrement du type marchand");
	}
}

module.exports.updateMerchantType = async (req, res) => {
    const  {
        id,
		    label,
		    description
	} = req.body

	if (label === "" || label == undefined || label == null)
		return reject(res, "Le libélle ne dois pas être vide");

    try {
        	let merchantType = await MerchantTypeModel.findOne({_id: mongoose.Types.ObjectId(id)});
            if (!merchantType)
              return reject(res, "Le Type marchand est inconnu ou inexistante");

           
              merchantType.label = label;
              merchantType.description = description;
              await merchantType.save();
              return respond(res, "Le type marchand modifié avec succès", merchantType)
    } catch (error) {
        console.log(error.message);
        return reject(res, "Une erreur est survenue pendant la modification du type marchand")
    }
}

module.exports.getAllMerchantType = async (req, res) => {
    try {
        const merchantTypes = await MerchantTypeModel.find();
        return respond(res,merchantTypes);
      } catch (error) {
        console.log(error.message);
        return reject(res,"Une erreur s'est produite lors de la recupération des types de marchand");
      }
}

module.exports.getMerchantTypeById = async (req, res) => {
    try {
        const merchantType = await MerchantTypeModel.findOne({ _id: req.params.id });
        if (!merchantType)
            return reject(res, "L'identifiant du type de marchant est inconnu ou inexistant");
        return respond(res,"", merchantType); 
      } catch (error) {
        console.log(error.message);
        return reject(res,"Une erreur s'est produite lors de la recupération des types de marchand");
      }
}

module.exports.deleteMerchantTypeById = async (req, res) => {
    try {
        MerchantTypeModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.activeOrDesactiveMerchantTypeById = async (req, res, next) => {
    const id = req.params.id;
    if (id === "" || !id || id == null)
      return reject(res, "L'identifiant du type de marchand est obligatoire");
    try {
      const merchantType = await MerchantTypeModel.findOne({ id });
  
      if (merchantType === null)
        return reject(res, "Le type de marchand est inconnue ou inexistante");
      merchantType.active = !merchantType.active;
      await merchantType.save();
      return respond( res,"Le type de marchand a été modifier avec succès",  merchantType);
    } catch (error) {
      console.log(error.message);
      return reject(
        res,
        "Une erreur s'est produite lors de l'activation ou la désactivation du type du marchand"
      );
    }
  };

  module.exports.getAllTypeMarchandByStatus = async (req, res, next) => {
    const active =
      req.params.status.toLocaleUpperCase() == "ACTIVATE"
        ? true
        : req.params.status.toLocaleUpperCase() == "DESACTIVATE"
        ? false
        : null;
  
    if (active === null)
      return reject( res, "Le statut demandé est inconnu ou inexistant" );

    try {
      const merchantType = await MerchantTypeModel.find({ active });
  
      return respond(res, "",merchantType);
    } catch (error) {
      return reject( res, "Une erreur s'est produite pendant la recupération des types marchands" );
    }
  };