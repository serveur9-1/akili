const { respond, reject } = require("../../helpers");
const MerchantServiceModel = require("../../models/merchant_service/merchant_service.model");

module.exports.createMerchantService = async (req, res, next) => {
  const { callbackfront,idServiceType, returnUrl } = req.body;

  if (callbackfront === "" || callbackfront == undefined || callbackfront == null) return reject(res, "Le callbackurl  du service marchand ne dois pas être vide");
  if (idServiceType === "" || idServiceType == undefined || idServiceType == null) return reject(res, "L'idServiceType du service marchand ne dois pas être vide");
  if (returnUrl === "" || returnUrl == undefined || returnUrl == null) return reject(res, "returnUrl du service marchand ne dois pas être vide");

  try {
    let type = new MerchantServiceModel();
    type.callbackfront = callbackfront;
    type.idServiceType = idServiceType;
    type.returnUrl = returnUrl;
    await type.save();
    req.merchandService=type
    next()
   // return respond(res, type, "Le service marchand à été créer avec succès ");
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant l'enregistrement du service marchand"
    );
  }
};

module.exports.updateMerchantService = async (req, res) => {
  const { id, name, description } = req.body;

  if (name === "" || name == undefined || name == null)
    return reject(res, "Le nom du service marchand ne dois pas être vide");

  try {
    let serviceMerchant = await MerchantServiceModel.findOne({
      _id: mongoose.Types.ObjectId(id),
    });
    if (!serviceMerchant)
      return reject(res, "Le service marchand est inconnue ou inexistante");

      type.name = name;
      type.email = name;
      type.description = description;
    await type.save();
    return respond(res, "Le service marchand à été modifier avec succès", serviceMerchant);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant la modification du service marchand"
    );
  }
};

module.exports.getAllMerchantService = async (req, res) => {
  try {
    const serviceMerchants = await MerchantServiceModel.find().sort({ createdAt: -1 });
    return respond(res,"", serviceMerchants);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des services marchand"
    );
  }
};

module.exports.getMerchantServiceById = async (req, res) => {
  try {
    const serviceMerchant = await MerchantServiceModel.findOne({ _id: req.params.id });
    if (!serviceMerchant)
      return reject(
        res,
        "L'identifiant du service marchand est inconnu ou inexistant"
      );
    return respond(res,"", serviceMerchant);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération du type de service marchand"
    );
  }
};

module.exports.deletMerchantServiceById = async (req, res) => {
  try {
    MerchantServiceModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.activeOrDesactiveMerchantServiceById = async (req, res, next) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant de l'application est obligatoire");
  try {
    const serviceMerchant = await MerchantServiceModel.findOne({ id });

    if (serviceMerchant === null)
      return reject(res, "Le service marchand est inconnue ou inexistante");
      serviceMerchant.active = !serviceMerchant.active;
    await serviceMerchant.save();
    return respond(res, "Le service marchand a été modifié avec succès", serviceMerchant);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de l'activation ou la désactivation du service marchand"
    );
  }
};

module.exports.getMerchantServiceByStatus = async (req, res, next) => {
  const active =
    req.params.active.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.active.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return reject(res, "Le statut demandé est inconnu ou inexistant");

  try {
    const serviceMerchant = await MerchantServiceModel.find({ active });
    return respond(res,"", serviceMerchant);
  } catch (error) {
    console.log(error);
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des services marchand par status"
    );
  }
};