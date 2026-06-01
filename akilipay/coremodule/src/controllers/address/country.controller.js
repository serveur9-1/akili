const { reject, respond } = require("../../helpers");
const CountryModel = require("../../models/address/country.model");
const CurrencyModel = require("../../models/currency/currency.model");

module.exports.createCountry = async (req, res) => {
  // const { code, shortLabel, longLabel, city, idCurrency } = req.body;
  const { code,city, shortLabel, longLabel, idCurrency } = req.body;

  if (code === "" || code == undefined || code == null)
    return reject(res, "Le code est obligatoire");

  if (shortLabel === "" || shortLabel == undefined || shortLabel == null)
    return reject(res, "Le libélle est obligatoire");

  if (longLabel === "" || longLabel == undefined || longLabel == null)
    return reject(res, "Le libélle est obligatoire");

  if (idCurrency === "" || idCurrency == undefined || longLabel == null)
    return reject(res, "L'id de la devise est obligatoire");

  // if (city.name === "" || city.name == undefined || city.name == null)
  //   return reject(res, "Le nom de la ville est obligatoire");

  // if (
  //   city.street.name === "" ||
  //   city.street.name == undefined ||
  //   city.street.name == null
  // )
  //   return reject(res, "Le nom de la commune est obligatoire");

  try {
    const currency = await CurrencyModel.findById(idCurrency);
    if (!currency) {
      return reject(res,"La devise est inconnue ou inexistante");
    }

    const newCountry = new CountryModel();
    newCountry.code = code;
    newCountry.shortLabel = shortLabel;
    newCountry.longLabel = longLabel;
    newCountry.idCurrency = idCurrency;
    newCountry.city.name = city.name;
    newCountry.city.street.name = city.street.name;
    await newCountry.save();
    return respond(res, "Un nouveau pays a été crée avec succès", newCountry)

  } catch (error) {
    console.log("error.message");
    return reject(res,"Une erreur est survenue pendant l'enregistrement du pay");
  }
};

module.exports.updateCountry = async (req, res) => {
  // let { id, code, shortLabel, longLabel, city, idCurrency } = req.body;
  let { id, code, shortLabel, longLabel, city, idCurrency } = req.body;
  if (code === "" || code == undefined || code == null)
  return reject(res, "Le code est obligatoire");

  if (shortLabel === "" || shortLabel == undefined || shortLabel == null)
    return reject(res, "Le libélle est obligatoire");

  if (longLabel === "" || longLabel == undefined || longLabel == null)
    return reject(res, "Le libélle est obligatoire");

  if (idCurrency === "" || idCurrency == undefined || longLabel == null)
    return reject(res, "L'id de la devise est obligatoire");


  try {
    const country = await CountryModel.findById(id);

    if (!country) {
      return reject("Ce pays est inconnu ou inexistant");
    }

    const currency = await CurrencyModel.findById(idCurrency);

    if (!currency) {
      return reject("Ce pays est inconnu ou inexistant");
    }

    //const newCountry = new CountryModel();
    country.code = code;
    country.shortLabel = shortLabel;
    country.longLabel = longLabel;
    country.idCurrency = idCurrency;
    country.city.name = city.name;
    country.city.street.name = city.street.name;
    await country.save();
    return respond(res, "Un nouveau pays a été modifié avec succès", country)

  } catch (error) {
    console.log(error.message);
    return reject(res,"Une erreur est survenue pendant la modification du pays");
  }
};

module.exports.getAllCountry = async (req, res) => {
  try {
    const country = await CountryModel.find().sort({ createdAt: -1 }).populate("idCurrency");
    return respond(res, country)

  } catch (error) {
    console.log(error.message);
    return reject(res,"Une erreur est survenue pendant la récupération des pays");
  }
};

module.exports.getCountryById = async (req, res) => {
  try {
    const country = await CountryModel.findOne({ _id: req.params.id }).populate(
      "idCurrency"
    );
    if (!country)
      return reject("L'identifiant du pays est inconnu ou inexistant");
    
    return respond(res,"Récupération d'un pays", country)

  } catch (error) {
    console.log(error.message);
    return reject(res, "Une erreur est survenue pendant la récupération des pays");
  }
};

module.exports.getCountryByCurrencyId = async (req, res) => {
  try {
    console.log("Country --- ",  req.params.idCurrency,);

    const country = await CountryModel.findOne({
      idCurrency: req.params.idCurrency,
    });
    if (!country)
      return reject("L'identifiant de la devise est inconnu ou inexistant");
    return respond(res,"", country)
  } catch (error) {
    console.log(error.message);
    return reject("Une erreur est survenue pendant la récupération des pays");
  }
};

module.exports.getCountryByCurrencyCode = async (req, res) => {
  try {
    const countryCode = (req.params.code).toUpperCase()
    const country = await CountryModel.findOne({
      code: countryCode,
    });

  if (!country)
    return reject("Le code de la devise est inconnu ou inexistant");
  return respond(res,"", country)

  } catch (error) {
    console.log(error);
    return reject("Une erreur est survenue pendant la récupération des pays");
  }
};

module.exports.getCountryByCurrencyLabel = async (req, res) => {
  try {
    const country = await CountryModel.findOne({
      label: req.params.label,
    }).populate("idCurrency");

  if (!country)
    return reject("Le libelle de la devise est inconnu ou inexistant");
  return respond(res,"", country)
  } catch (error) {
    console.log(error);
    return reject("Une erreur est survenue pendant la récupération des pays");
  }
};

module.exports.activeOrDesactiveCountry = async (req, res) => {

    if (!req.params.id) 
          return reject("L'identifiant du pays est inconnu ou inexistant");

  try {
    const country = await CountryModel.findOne({ _id: req.params.id }).populate(
        "idCurrency"
      );
    if (!country)
      return reject("Le libelle de la devise est inconnu ou inexistant");
    country.active = !country.active;
    await country.save();
    return respond(res, "La Modification été effectué avec succès.", country)
   
  } catch (error) {
    console.log(error.message);
    return reject("Une erreur est survenue pendant la du status");
  }

};

module.exports.deleteCountryById = async (req, res, next) => {
	try {
		CountryModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.getCountryByStatus = async (req, res, next) => {
  const active =
    req.params.active.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.active.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return reject(res, "Le pays demandé est inconnu ou inexistant");

  try {
    const application = await ApplicationModel.find({ active });

    return respond(res, application);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des pays par status"
    );
  }
};