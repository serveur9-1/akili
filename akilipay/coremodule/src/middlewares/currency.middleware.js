const CurrencyModel = require("../models/currency/currency.model");

const checkCurrencyLabelExist = (req, res, next) => {
    console.log( req.body.label);
    // Username
    CurrencyModel.findOne({
      name: req.body.label
    }).exec((err, currency) => {
      if (err) {
        res.status(500).send({ message: err });
        return;
      }
  
      if (currency) {
        res.status(400).send({ message: "Échec ! La dévise existe déja !" });
        return;
      }
      next();
    });
  };
 
  
module.exports = checkCurrencyLabelExist;