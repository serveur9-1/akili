const { reject, respond } = require("../../helpers");
const AddressModel = require("../../models/address/address.model");
const CountryModel = require("../../models/address/country.model");


module.exports.createAddress = async (req, res) => {
    const { postalCode, idCountry } = req.body;

    if (!idCountry || idCountry === "")
		  return reject(res, "Le pays est obligatoire");
   
    try {
        const pays = await CountryModel.findOne({
            _id: idCountry,
        });
        if (!pays) 
            return reject(res, "Le pays est inconnu ou inexistant"); 

        let newAddress = new AddressModel()
        newAddress.postalCode = postalCode
        newAddress.idCountry = idCountry
        await newAddress.save();
        return respond(res, "L'adresse a été crée avec succès", newAddress)

        
    } catch (error) {
        console.log(error.message);
        return reject(res, "Une erreur est survenue pendant la création de l'adresse"); 
    }
}

module.exports.updateAddress = async (req, res) => {
    const { id, postalCode } = req.body;


    if (!id || id === "")
      return  reject(res, "L'id adresse est obligatoire")


    try {
        let address = await AddressModel.findById(id);
        if (!address)
            return reject(res, "L'identifiant de l'adresse est inconnu ou inexistant")
          
        address.postalCode = postalCode;

        await address.save();
        return respond(res, address, "L'adresse a été modifié avec succès")
        
    } catch (error) {
        console.log(error.message);
        return  reject(res, "Une erreur est survenue pendant la modification de l'adresse")

    }
}


module.exports.getAllAddress = async (req, res) => {
    try {
        const address = await AddressModel.find().sort({ createdAt: -1 }).populate("idCountry");
        return respond(res, address)
      } catch (error) {
        console.log(error.message);
        return  reject(res, "Une erreur est survenue pendant la recupération des adresses")
      }
} 


module.exports.getAddressById = async (req, res) => {
    try {
        const address = await AddressModel.findOne({ _id: req.params.id }).populate(
          "idCountry"
        );
        if (!address)
         return reject(res, "L'identifiant de l'adresse est inconnu ou inexistant")

         return respond(res,"", address)
        } catch (error) {
        console.log(error.message);
        return  reject(res, "Une erreur est survenue pendant la recupération de l'adresses")

      }
}

module.exports.activateOrDesactivateAddress = async (req, res) => {
    if (!req.params.id) {
      return  reject(res, "L'identifiant de l'adresse est inconnu ou inexistant")
	}

  try {
    const address = await AddressModel.findOne({ _id: req.params.id })
    if (!address)
    return  reject(res, "L'identifiant du pays est inconnu ou inexistant")

    address.active = !address.active;
    await address.save();
    return respond(res, address,"Changement effectué avec succès")
    
  } catch (error) {
    console.log(error.message);
    return res.json({
        status: false,
        message: "Une erreur est survenue pendant l'activation ou la désactivation",
      });
  }
}

module.exports.deleteAddress= async (req, res, next) => {
	try {
		AddressModel.findByIdAndRemove(req.params.id, (err, doc) => {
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