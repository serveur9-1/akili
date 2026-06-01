const { respond } = require("../../helpers");
const PaymentMeanModel = require("../../models/transactions/payment_mean.model");

module.exports.createPaymentMean = async (req, res) => {
    const {name,email,description} = req.body;
    if (name === "" || name == undefined || name == null) return reject(res, "Le nom du moyen de paiement ne dois pas être vide");
    if (email === "" || email == undefined || email == null) return reject(res, "L'email du moyent de paiement ne dois pas être vide");
    
    try {
        let payementMean = new PaymentMeanModel()
        payementMean.name = name;
        payementMean.email = email;
        payementMean.description = description;
        await payementMean.save();
        return respond(res, "Moyen de paiement crée avec succès !", payementMean)
    } catch (error) {
        console.log(error);
        return reject(res,"Une erreur est survenue pendant l'enregistrement du moyen de paiement");
    }
}

module.exports.updatePaymentMean = async (req, res) => {
    const {id, name,email,description} = req.body;
    if (id === "" || id == undefined || id == null) return reject(res, "L'identifiant du moyen de paiement ne dois pas être vide");
    if (name === "" || name == undefined || name == null) return reject(res, "Le nom du moyen de paiement ne dois pas être vide");
    if (email === "" || email == undefined || email == null) return reject(res, "L'email du moyent de paiement ne dois pas être vide");
    
    try {
        let payementMean =  PaymentMeanModel.findOne( {_id: mongoose.Types.ObjectId(id),})
        if (!payementMean) return reject(res,"Moyen de paiement introuvable !");

        payementMean.name = name;
        payementMean.email = email;
        payementMean.description = description;
        await payementMean.save();
        return respond(res, "Moyen de paiement modifié avec succès !", payementMean)
    } catch (error) {
        console.log(error);
        return reject(res,"Une erreur est survenue pendant la modification du moyen de paiement");
    }
}

module.exports.getAllPaymentMean = async (req, res) => {
    try {
        const payementMean = await PaymentMeanModel.find();
        return respond(res, payementMean);
      } catch (error) {
        console.log(error.message);
        return reject(
          res,
          "Une erreur s'est produite lors de la recupération des moyens de paiement"
        );
      }
}

module.exports.getByIdPaymentMean = async (req, res) => {
    const id = req.params.id;
    if (!id || id === "")
    return reject(res, "L'identifiant du moyen de paiement est obligatoire");

  try {
    const payementMean = await PaymentMeanModel.findOne({ id });

    if (!payementMean)
      return reject(res, "Le moyen de paiement est inconnue ou inexistante");

      return respond(res, payementMean);

  } catch (error) {
    console.log(error.message);
	return reject(res, "Une erreur s'est produite lors de la recupération du moyen de paiement");
}
}

module.exports.deletePaymentMeanById = async (req, res) => {
    try {
        PaymentMeanModel.findByIdAndRemove(req.params.id, (err, doc) => {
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
module.exports.activeOrDesactivePaymentMean = async (req, res) => {
    const id = req.params.id;
    if (id === "" || !id || id == null)
      return reject(res, "L'identifiant du moyen est obligatoire");
    try {
      const paymentMean = await PaymentMeanModel.findOne({ id });
  
      if (paymentMean === null)
        return reject(res, "Le moyen de paiement est inconnue ou inexistante");
        paymentMean.active = !paymentMean.active;
      await paymentMean.save();
      return respond(res, "Le moyen de paiement a été modifié avec succès", paymentMean);
    } catch (error) {
      console.log(error.message);
      return reject(
        res,
        "Une erreur s'est produite lors de l'activation ou la désactivation du moyen de paiement"
      );
    }
}

module.exports.getPaymentMeanByActiveOrDesactive = async (req, res) => {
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
    const payementMean = await PaymentMeanModel.find({ active });

    return respond(res, payementMean);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des dévises"
    );
  }
}