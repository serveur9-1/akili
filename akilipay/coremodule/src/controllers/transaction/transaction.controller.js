const mongoose = require("mongoose");
const TransactionModel = require("../../models/transactions/transaction.model");
const { respond, reject } = require("../../helpers");

module.exports.createTransaction = async (req, res) => {
  const {
    reference, amount, callbackUrl, cancelUrl, currency, motif, country, language, paymentNumber, token, redirectionToken, idServiceMerchand, PaymentMean, PaymentMode } = req.body.data;
  console.log(req.body.data)
  if (reference === "" || reference == undefined || reference == null) return reject(res, "La reference de la transaction ne dois pas être vide");
  if (amount === "" || amount == undefined || amount == null) return reject(res, "Le montant de la transaction ne dois pas être vide");
  if (paymentNumber === "" || paymentNumber == undefined || paymentNumber == null) return reject(res, "Le numéro de la transaction ne dois pas être vide");
  if (idServiceMerchand === "" || idServiceMerchand == undefined || idServiceMerchand == null) return reject(res, "Le service marchand ne dois pas être vide");
  if (PaymentMean === "" || PaymentMean == undefined || PaymentMean == null) return reject(res, "Le moyen de paiement ne dois pas être vide");
  if (PaymentMode === "" || PaymentMode == undefined || PaymentMode == null) return reject(res, "Le mode de paiement ne dois pas être vide");
  try {

    var trans = await TransactionModel.findOne({reference:reference})
    if(!trans){
      let transaction = new TransactionModel();
      transaction.reference = reference
      transaction.amount = amount
      transaction.country = country
      transaction.currency = currency
      transaction.motif = motif
      transaction.language = language
      transaction.paymentNumber = paymentNumber
      transaction.token = token
      transaction.redirectionToken = redirectionToken
      transaction.idServiceMerchand = idServiceMerchand
      transaction.PaymentMean = PaymentMean
      transaction.PaymentMode = PaymentMode
      transaction.callbackUrl = callbackUrl
      transaction.cancelUrl = cancelUrl
      await transaction.save();
      return respond(res, transaction, "Transaction crée avec succès !")
  
    }else{
      return reject(res,"transaction existe deja")
    }
  
  } catch (error) {
    console.log(error);
    return reject(res, "Une erreur est survenue pendant l'enregistrement de la transaction");
  }
};


module.exports.updateTransaction = async (req, res) => {
  const {
    id, reference, amount, callbackUrl, cancelUrl, currency, motif, country, language, paymentNumber, token, redirectionToken, idServiceMerchand, PaymentMean, PaymentMode } = req.body.data;
  console.log(req.body)

  if (id === "" || id == undefined || id == null)
    return reject(res, "L'id de la transaction ne dois pas être vide");

  if (reference === "" || reference == undefined || reference == null) return reject(res, "La reference de la transaction ne dois pas être vide");
  if (amount === "" || amount == undefined || amount == null) return reject(res, "Le montant de la transaction ne dois pas être vide");
  if (paymentNumber === "" || paymentNumber == undefined || paymentNumber == null) return reject(res, "Le numéro de la transaction ne dois pas être vide");
  if (idServiceMerchand === "" || idServiceMerchand == undefined || idServiceMerchand == null) return reject(res, "Le service marchand ne dois pas être vide");
  if (PaymentMean === "" || PaymentMean == undefined || PaymentMean == null) return reject(res, "Le moyen de paiement ne dois pas être vide");
  if (PaymentMode === "" || PaymentMode == undefined || PaymentMode == null) return reject(res, "Le mode de paiement ne dois pas être vide");
  try {


    var transaction = await TransactionModel.findOne({ _id:id });
    if (!transaction) {
      return reject(res, "transaction inexistante")
    } else {

      if(transaction.status==="WAIT")return reject(res,"transaction deja validé")
      console.log(transaction)
      transaction.reference = reference
      transaction.amount = amount
      transaction.country = country
      transaction.currency = currency
      transaction.motif = motif
      transaction.language = language
      transaction.paymentNumber = paymentNumber
      transaction.token = token
      transaction.redirectionToken = redirectionToken
      transaction.idServiceMerchand = idServiceMerchand
      transaction.PaymentMean = PaymentMean
      transaction.PaymentMode = PaymentMode
      transaction.callbackUrl = callbackUrl
      transaction.cancelUrl = cancelUrl
      transaction.status = "WAIT"
      transaction.save();
      return respond(res,  transaction)
    }


  } catch (error) {
    console.log(error);
    return reject(res, "Une erreur est survenue pendant l'enregistrement de la transaction");
  }
};
module.exports.getAllTransaction = async (req, res) => {
  try {
    const transaction = await TransactionModel.find();
    return respond(res, transaction);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des transactions"
    );
  }
};
module.exports.getTransactionById = async (req, res) => {
  const id = req.params.id;
  if (!id || id === "")
    return reject(res, "L'identifiant de la transaction est obligatoire");

  try {
    const transaction = await TransactionModel.findOne({ id });

    if (!transaction)
      return reject(res, "Cette transaction est inconnue ou inexistante");

    return respond(res, transaction);

  } catch (error) {
    console.log(error.message);
    return reject(res, "Une erreur s'est produite lors de la recupération de la transaction");
  }
};
module.exports.getTransactionByActiveOrDesactive = async (req, res) => {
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
    const transaction = await TransactionModel.find({ active });

    return respond(res, transaction);
  } catch (error) {
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des transactions"
    );
  }
};
module.exports.deleteTransactionById = async (req, res) => {
  try {
    TransactionModel.findByIdAndRemove(req.params.id, (err, doc) => {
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
module.exports.activeOrDesactiveTransactionById = async (req, res) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant du moyen est obligatoire");
  try {
    const transaction = await TransactionModel.findOne({ id });

    if (transaction === null)
      return reject(res, "Cette transaaction est inconnue ou inexistante");
    transaction.active = !transaction.active;
    await transaction.save();
    return respond(res, "Le moyen de paiement a été modifié avec succès", transaction);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de l'activation ou la désactivation de la transaction"
    );
  }
};
