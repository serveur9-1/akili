const uuid4 = require('uuid4');

module.exports.generateuuid4 = async (req, res, next) => {
    var id = uuid4();

    return res.json({status: true, uuid4: id});
}

module.exports.base64encoded = async (string) => {
    return Buffer.from(string).toString('base64');
}