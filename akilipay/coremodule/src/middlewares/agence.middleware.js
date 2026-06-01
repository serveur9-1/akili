const AgenceModel = require("../models/agence/agence.model");

checkDuplicateAgencenameOrReference = (req, res, next) => {
    console.log( req.body.name);
    console.log( req.body.reference);
    // Username
    AgenceModel.findOne({
      name: req.body.name
    }).exec((err, agence) => {
      if (err) {
        res.status(500).send({ message: err });
        return;
      }
  
      if (agence) {
        res.status(400).send({ message: "Échec ! Le nom de l'agence est déjà utilisé !" });
        return;
      }
  
      // reference
      AgenceModel.findOne({
        reference: req.body.reference
      }).exec((err, user) => {
        if (err) {
          res.status(500).send({ message: err });
          return;
        }
  
        if (user) {
          res.status(400).send({ message: "Échec ! La reference de l'agence est déjà utilisée !" });
          return;
        }
  
        next();
      });
    });
  };

  const verifyAgence = {
    checkDuplicateAgencenameOrReference
  };
  
  module.exports = verifyAgence;