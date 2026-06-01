const mongoose = require("mongoose");
const { reject, respond } = require("../../helpers");
const CurrencyModel = require("../../models/currency/currency.model");

module.exports.createCurrency = async (req, res) => {
  let { code, label } = req.body;
  if (code === "" || code == undefined || code == null)
    return reject(res, "Le code ne dois pas être vide");
  if (label === "" || label == undefined || label == null)
    return reject(res, "Le libélle ne dois pas être vide");

  try {
    let currency = new CurrencyModel();
    currency.label = label;
    currency.code = code;
    await currency.save();
    return res.json({
      status: true,
      message: "La devise a été crée avec succès",
      data: currency,
    });
  } catch (error) {
    console.log(error.message);
    return res.json({
      status: false,
      message: "Une erreur est survenue pendant l'enregistrement de la devise",
    });
  }
};

module.exports.updateCurrency = async (req, res) => {
  let { id, code, label } = req.body;
  if (id === "" || id == undefined || id == null)
    return reject(res, "L'identifiant ne doit pas être vide");
  if (code === "" || code == undefined || code == null)
    return reject(res, "Le code ne doit pas être vide");
  if (label === "" || label == undefined || label == null)
    return reject(res, "Le libélle ne doit pas être vide");

  try {
    let currency = await CurrencyModel.findOne({
      _id: mongoose.Types.ObjectId(id),
    });
    if (!currency) {
      return res.json({
        status: false,
        message: "La devise recherchée est inconnu ou inexistante",
      });
    }
    currency.code = code;
    currency.label = label;
    await currency.save();
    return res.json({
      status: true,
      message: "La dévise a été modifier avec succès",
      data: currency,
    });
  } catch (error) {
    console.log("error: ", error.message);
    return res.json({
      status: false,
      message: "Une erreur est survenue pendant la modification de la dévise",
    });
  }
};

module.exports.getAllCurrency = async (req, res) => {
  try {
    const currencies = await CurrencyModel.find();
    return respond(res, currencies);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des dévices"
    );
  }
};

module.exports.getCurrencyById = async (req, res) => {
  const id = req.params.id;

  if (!id || id === "")
    return reject(res, "L'identifiant de la dévise est obligatoire");

  try {
    const currency = await CurrencyModel.findOne({ id });

    if (currency === null)
      return reject(res, "La dévise est inconnue ou inexistante");

      return respond(res, currency);

  } catch (error) {
    console.log(error.message);
	return reject(res, "Une erreur s'est produite lors de la recupération de la dévise");
    // return res.json({
    //   status: false,
    //   message: "Une erreur s'est produite lors de la recupération de la dévise",
    // });

  }
};

module.exports.deleteCurrency = async (req, res) => {
  try {
    CurrencyModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.activeOrDesactiveCurrency = async (req, res, next) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant de la dévise est obligatoire");
  try {
    const currency = await CurrencyModel.findOne({ id });

    if (currency === null)
      return reject(res, "La dévise est inconnue ou inexistante");

    currency.active = !currency.active;
    await currency.save();
    return res.json({
      status: true,
      message: "La dévise a été modifier avec succès",
      data: currency,
    });
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération de la dévise"
    );
  }
};

module.exports.getAllCurrencyByStatus = async (req, res, next) => {
  const active =
    req.params.status.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.status.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return res.json({
      status: false,
      message: "Le statut demandé est inconnu ou inexistant",
    });

  try {
    const currency = await CurrencyModel.find({ active });

    return respond(res, currency);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des dévises"
    );
  }
};
