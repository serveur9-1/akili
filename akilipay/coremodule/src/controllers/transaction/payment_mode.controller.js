
const { respond,reject } = require("../../helpers");
const PaymentModeModel = require("../../models/transactions/payment_mode.model");

module.exports.createPaymentMode = async (req, res) => {
    const {name,description} = req.body;
    if (name === "" || name == undefined || name == null) return reject(res, "Le nom du moyen de paiement ne dois pas être vide");
    
    try {
        let paymentMode = new PaymentModeModel()
        paymentMode.name = name;
        paymentMode.description = description;
        await paymentMode.save();
        return respond(res, "Mode de paiement crée avec succès !", payementMean)
    } catch (error) {
        console.log(error);
        return reject(res,"Une erreur est survenue pendant l'enregistrement du mode de paiement");
    }
}

module.exports.updatePaymentMode = async (req, res) => {
    const {id, name,description} = req.body;
    if (id === "" || id == undefined || id == null) return reject(res, "L'identifiant du moyen de paiement ne dois pas être vide");
    if (name === "" || name == undefined || name == null) return reject(res, "Le nom du moyen de paiement ne dois pas être vide");
    
    try {
        let paymentMode =  PaymentModeModel.findOne( {_id: mongoose.Types.ObjectId(id),})
        if (!paymentMode) return reject(res,"Mode de paiement introuvable !");

        paymentMode.name = name;
        paymentMode.description = description;
        await paymentMode.save();
        return respond(res, "Mode de paiement modifié avec succès !", paymentMode)
    } catch (error) {
        console.log(error);
        return reject(res,"Une erreur est survenue pendant la modification du moyen de paiement");
    }
}

module.exports.getAllPaymentMode = async (req, res) => {
    try {
        const paymentMode = await PaymentModeModel.find();
        return respond(res, paymentMode);
      } catch (error) {
        console.log(error.message);
        return reject(
          res,
          "Une erreur s'est produite lors de la recupération des modes de paiement"
        );
      }
}

module.exports.getPaymentModeById = async (req, res) => {
    const id = req.params.id;
    if (!id || id === "")
    return reject(res, "L'identifiant du mode de paiement est obligatoire");

  try {
    const paymentMode = await PaymentModeModel.findOne({ id });

    if (!paymentMode)
      return reject(res, "Le mode de paiement est inconnue ou inexistante");

      return respond(res, paymentMode);

  } catch (error) {
    console.log(error.message);
	return reject(res, "Une erreur s'est produite lors de la recupération du mode de paiement");
}
}

module.exports.deletePaymentModeById = async (req, res) => {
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

module.exports.activeOrDesactivePaymentModeById = async (req, res) => {

}

module.exports.getPaymentModeByActiveOrDesactive = async (req, res) => {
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
    const paymentMode = await PaymentModeModel.find({ active });

    return respond(res, paymentMode);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des dévises"
    );
  }
}