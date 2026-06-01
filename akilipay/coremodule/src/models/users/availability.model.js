const mongoose = require("mongoose");

const availabilitySchema = new mongoose.Schema(
  {
    duration: { type: Boolean },
    availability: {
      availableTime: { type: Date },
      unavailableTime: { type: Date },
      countDisponibilityTime: { type: Number },
      countIndisponibilityTime: { type: Number },
    },
    idProfile: { type: mongoose.Schema.Types.ObjectId, ref: "Profil" },
  },
  { timestamps: true }
);

const AvailabilityModel = mongoose.model("Availability", availabilitySchema);

module.exports = AvailabilityModel;
