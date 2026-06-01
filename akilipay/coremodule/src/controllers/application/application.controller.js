const { respond, reject } = require("../../helpers");
const ApplicationModel = require("../../models/application/application.model");

module.exports.createApplication = async (req, res,next) => {
  const { name, description } = req.body;

  if (name === "" || name == undefined || name == null)
    return reject(res, "Le nom de l'applicaton ne dois pas être vide");

 // try {
    let application = new ApplicationModel();
    application.name = name;
    application.desciption = description;
    await application.save();
    req.application=application
    next()
 //   return respond(res, "Application crée avec succès", application);
 
/*  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant l'enregistrement de l'application"
    );
  }*/
};

module.exports.updateApplication = async (req, res) => {
  const { id, name, description } = req.body;

  if (name === "" || name == undefined || name == null)
    return reject(res, "Le nom de l'applicaton  ne dois pas être vide");

  try {
    let application = await ApplicationModel.findOne({
      _id: mongoose.Types.ObjectId(id),
    });
    if (!application)
      return reject(res, "L'application est inconnue ou inexistante");

    application.name = name;
    application.description = description;
    await application.save();
    return respond(res, "L'application modifié avec succès", application);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant la modification de l'application"
    );
  }
};

module.exports.getAllApplication = async (req, res) => {
  try {
    const applications = await ApplicationModel.find().sort({ createdAt: -1 });
    return respond(res, applications);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des applications"
    );
  }
};

module.exports.getApplicationById = async (req, res) => {
  try {
    const application = await ApplicationModel.findOne({ _id: req.params.id });
    if (!application)
      return reject(
        res,
        "L'identifiant de l'application est inconnu ou inexistant"
      );
    return respond(res, application);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération de l'application"
    );
  }
};

module.exports.deleteApplicationById = async (req, res) => {
  try {
    ApplicationModel.findByIdAndRemove(req.params.id, (err, doc) => {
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

module.exports.activeOrDesactiveApplicationById = async (req, res, next) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant de l'application est obligatoire");
  try {
    const application = await ApplicationModel.findOne({ id });

    if (application === null)
      return reject(res, "L'application est inconnue ou inexistante");
    application.active = !application.active;
    await application.save();
    return respond(res, "L'application a été modifié avec succès", application);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de l'activation ou la désactivation de l'application"
    );
  }
};

module.exports.getApplicationByStatus = async (req, res, next) => {
  const active =
    req.params.active.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.active.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return reject(res, "Le statut demandé est inconnu ou inexistant");

  try {
    const application = await ApplicationModel.find({ active });

    return respond(res, application);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des applications par status"
    );
  }
};
