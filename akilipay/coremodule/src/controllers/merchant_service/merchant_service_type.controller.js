const { respond, reject } = require("../../helpers");
const MerchantServiceTypeModel = require("../../models/merchant_service/merchant_service_type.model");

module.exports.createMerchantServiceType = async (req, res) => {
  const { name, description } = req.body;

  if (name === "" || name == undefined || name == null)
    return reject(res, "Le nom du type de service marchand ne dois pas être vide");

  try {
    let type = new MerchantServiceTypeModel();
    type.name = name;
    type.description = description;
    await type.save();
    return respond(res, "Le type de service marchand à été créer avec succès", type);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant l'enregistrement du type de service marchand"
    );
  }
};

module.exports.updateMerchantServiceType = async (req, res) => {
  const { id, name, description } = req.body;

  if (name === "" || name == undefined || name == null)
    return reject(res, "Le nom du type de service marchand ne dois pas être vide");

  try {
    let type = await MerchantServiceTypeModel.findOne({
      _id: mongoose.Types.ObjectId(id),
    });
    if (!type)
      return reject(res, "Le type de service marchand est inconnue ou inexistante");

      type.name = name;
      type.description = description;
    await type.save();
    return respond(res, "Le type de service marchand à été modifier avec succès", type);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant la modification du type de service marchand"
    );
  }
};

module.exports.getAllMerchantServiceType = async (req, res) => {
  try {
    const types = await MerchantServiceTypeModel.find().sort({ createdAt: -1 });
    return respond(res,"", types);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des types de service marchand"
    );
  }
};

module.exports.getMerchantServiceTypeById = async (req, res) => {
  try {
    const type = await MerchantServiceTypeModel.findOne({ _id: req.params.id });
    if (!type)
      return reject(
        res,
        "L'identifiant du type de service marchand est inconnu ou inexistant"
      );
    return respond(res,"", type);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération du type de service marchand"
    );
  }
};

module.exports.deleteMerchantServiceTypeById = async (req, res) => {
  try {
    MerchantServiceTypeModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.activeOrDesactiveMerchantServiceTypeById = async (req, res, next) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant de l'application est obligatoire");
  try {
    const type = await MerchantServiceTypeModel.findOne({ id });

    if (type === null)
      return reject(res, "Le type est inconnue ou inexistante");
    type.active = !type.active;
    await type.save();
    return respond(res, "Le type a été modifié avec succès", type);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de l'activation ou la désactivation du type de service marchand"
    );
  }
};

module.exports.getAllMerchantServiceTypeByStatus = async (req, res, next) => {
  const active =
    req.params.active.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.active.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return reject(res, "Le statut demandé est inconnu ou inexistant");

  try {
    const type = await MerchantServiceTypeModel.find({ active });

    return respond(res,"", type);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des types de service marchand par status"
    );
  }
};