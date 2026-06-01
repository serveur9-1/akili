type = ['','info','success','warning','danger'];


demo = {
    initPickColor: function(){
        $('.pick-class-label').click(function(){
            var new_class = $(this).attr('new-class');
            var old_class = $('#display-buttons').attr('data-class');
            var display_div = $('#display-buttons');
            if(display_div.length) {
            var display_buttons = display_div.find('.btn');
            display_buttons.removeClass(old_class);
            display_buttons.addClass(new_class);
            display_div.attr('data-class', new_class);
            }
        });
    },

    initChartist: function(nep, naf, transaction, nepPay, nafPay, nbrPay, caNep, caNaf, caTotal){

        var dataSales = {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          series: [
            nep.split(','),
			naf.split(',')
          ]
        };

        var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: transaction,
          showArea: true,
          height: "245px",
          axisX: {
            showGrid: false,
          },
		  axisY: {
			offset: 100
		  },
          lineSmooth: Chartist.Interpolation.simple({
            divisor: 3
          }),
          showLine: true,
          showPoint: false,
        };

        var responsiveSales = [
          ['screen and (max-width: 640px)', {
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Line('#chartHours', dataSales, optionsSales, responsiveSales);

		// renouvellement charts
		var dataSales = {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          series: [
            nepPay.split(','),
			nafPay.split(',')
          ]
        };

        var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: nbrPay,
          showArea: true,
          height: "245px",
          axisX: {
            showGrid: false,
          },
		  axisY: {
			offset: 100
		  },
          lineSmooth: Chartist.Interpolation.simple({
            divisor: 3
          }),
          showLine: true,
          showPoint: false,
        };

        var responsiveSales = [
          ['screen and (max-width: 640px)', {
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Line('#chartRenouv', dataSales, optionsSales, responsiveSales);


		//     multiple bars chart
        var data = {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          series: [
            caNep.split(','),
            caNaf.split(',')
          ]
        };

        var options = {
            seriesBarDistance: 10,
            axisX: {
                showGrid: false
            },
			axisY: {
				offset: 100
			},
            height: "245px"
        };

        var responsiveOptions = [
          ['screen and (max-width: 640px)', {
            seriesBarDistance: 5,
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Line('#chartActivity', data, options, responsiveOptions);

    },

    initGoogleMaps: function(){
        var myLatlng = new google.maps.LatLng(40.748817, -73.985428);
        var mapOptions = {
          zoom: 13,
          center: myLatlng,
          scrollwheel: false, //we disable de scroll over the map, it is a really annoing when you scroll through page
          styles: [{"featureType":"water","stylers":[{"saturation":43},{"lightness":-11},{"hue":"#0088ff"}]},{"featureType":"road","elementType":"geometry.fill","stylers":[{"hue":"#ff0000"},{"saturation":-100},{"lightness":99}]},{"featureType":"road","elementType":"geometry.stroke","stylers":[{"color":"#808080"},{"lightness":54}]},{"featureType":"landscape.man_made","elementType":"geometry.fill","stylers":[{"color":"#ece2d9"}]},{"featureType":"poi.park","elementType":"geometry.fill","stylers":[{"color":"#ccdca1"}]},{"featureType":"road","elementType":"labels.text.fill","stylers":[{"color":"#767676"}]},{"featureType":"road","elementType":"labels.text.stroke","stylers":[{"color":"#ffffff"}]},{"featureType":"poi","stylers":[{"visibility":"off"}]},{"featureType":"landscape.natural","elementType":"geometry.fill","stylers":[{"visibility":"on"},{"color":"#b8cb93"}]},{"featureType":"poi.park","stylers":[{"visibility":"on"}]},{"featureType":"poi.sports_complex","stylers":[{"visibility":"on"}]},{"featureType":"poi.medical","stylers":[{"visibility":"on"}]},{"featureType":"poi.business","stylers":[{"visibility":"simplified"}]}]

        }
        var map = new google.maps.Map(document.getElementById("map"), mapOptions);

        var marker = new google.maps.Marker({
            position: myLatlng,
            title:"Hello World!"
        });

        // To add the marker to the map, call setMap();
        marker.setMap(map);
    },

	  showNotification: function(from, align){
    	color = Math.floor((Math.random() * 4) + 1);

    	$.notify({
        	icon: "ti-gift",
        	message: "Welcome to <b>Paper Dashboard</b> - a beautiful freebie for every web developer."

        },{
            type: type[color],
            timer: 4000,
            placement: {
                from: from,
                align: align
            }
        });
    },

    initTest: function(){
      console.log("function");
    },

    initDocumentationCharts: function(){
    //     	init single simple line chart
        var dataPerformance = {
          labels: ['6pm','9pm','11pm', '2am', '4am', '8am', '2pm', '5pm', '8pm', '11pm', '4am'],
          series: [
            [1, 6, 8, 7, 4, 7, 8, 12, 16, 17, 14, 13]
          ]
        };

        var optionsPerformance = {
          showPoint: false,
          lineSmooth: true,
          height: "200px",
          axisX: {
            showGrid: false,
            showLabel: true
          },
          axisY: {
            offset: 40,
          },
          low: 0,
          high: 16,
          height: "250px"
        };

        Chartist.Line('#chartPerformance', dataPerformance, optionsPerformance);

    //     init single line with points chart
        var dataStock = {
          labels: ['\'07','\'08','\'09', '\'10', '\'11', '\'12', '\'13', '\'14', '\'15'],
          series: [
            [22.20, 34.90, 42.28, 51.93, 62.21, 80.23, 62.21, 82.12, 102.50, 107.23]
          ]
        };

        var optionsStock = {
          lineSmooth: false,
          height: "200px",
          axisY: {
            offset: 40,
            labelInterpolationFnc: function(value) {
                return '$' + value;
              }

          },
          low: 10,
          height: "250px",
          high: 110,
            classNames: {
              point: 'ct-point ct-green',
              line: 'ct-line ct-green'
          }
        };

        Chartist.Line('#chartStock', dataStock, optionsStock);

    //      init multiple lines chart
        var dataSales = {
          labels: ['9:00AM', '12:00AM', '3:00PM', '6:00PM', '9:00PM', '12:00PM', '3:00AM', '6:00AM'],
          series: [
             [287, 385, 490, 562, 594, 626, 698, 895, 952],
            [67, 152, 193, 240, 387, 435, 535, 642, 744],
            [23, 113, 67, 108, 190, 239, 307, 410, 410]
          ]
        };

        var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: 1000,
          showArea: true,
          height: "245px",
          axisX: {
            showGrid: false,
          },
          lineSmooth: Chartist.Interpolation.simple({
            divisor: 3
          }),
          showLine: true,
          showPoint: false,
        };

        var responsiveSales = [
          ['screen and (max-width: 640px)', {
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Line('#chartHours', dataSales, optionsSales, responsiveSales);

    //      pie chart
        Chartist.Pie('#chartPreferences', {
          labels: ['62%','32%','6%'],
          series: [62, 32, 6]
        });

    //      bar chart
        var dataViews = {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          series: [
            [542, 443, 320, 780, 553, 453, 326, 434, 568, 610, 756, 895]
          ]
        };

        var optionsViews = {
          seriesBarDistance: 10,
          classNames: {
            bar: 'ct-bar'
          },
          axisX: {
            showGrid: false,

          },
          height: "250px"

        };

        var responsiveOptionsViews = [
          ['screen and (max-width: 640px)', {
            seriesBarDistance: 5,
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Bar('#chartViews', dataViews, optionsViews, responsiveOptionsViews);

    //     multiple bars chart
        var data = {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          series: [
            [542, 543, 520, 680, 653, 753, 326, 434, 568, 610, 756, 895],
            [230, 293, 380, 480, 503, 553, 600, 664, 698, 710, 736, 795]
          ]
        };

        var options = {
            seriesBarDistance: 10,
            axisX: {
                showGrid: false
            },
            height: "245px"
        };

        var responsiveOptions = [
          ['screen and (max-width: 640px)', {
            seriesBarDistance: 5,
            axisX: {
              labelInterpolationFnc: function (value) {
                return value[0];
              }
            }
          }]
        ];

        Chartist.Line('#chartActivity', data, options, responsiveOptions);

    },

    initChartistGraphSous: function(dates, nepSousQte, nafSousQte, maxQte, nepSousRev, nafSousRev, maxRev){

        var dataSales = {
            labels: dates.split(','),
            series: [
                nepSousQte.split(','),
                nafSousQte.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxQte,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartSousQte', dataSales, optionsSales, responsiveSales);

        var dataSales = {
            labels: dates.split(','),
            series: [
                nepSousRev.split(','),
                nafSousRev.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxRev,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartSousXof', dataSales, optionsSales, responsiveSales);
    },

    initChartistGraphPay: function(dates, nepPayQte, nafPayQte, maxQte, nepPayRev, nafPayRev, maxRev){

        var dataSales = {
            labels: dates.split(','),
            series: [
                nepPayQte.split(','),
                nafPayQte.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxQte,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartPayQte', dataSales, optionsSales, responsiveSales);

        var dataSales = {
            labels: dates.split(','),
            series: [
                nepPayRev.split(','),
                nafPayRev.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxRev,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartPayXof', dataSales, optionsSales, responsiveSales);
    },

    initChartistGraphSousBleble: function(dates, nepSousQte, maxQte, nepSousRev, maxRev){

      var dataSales = {
          labels: dates.split(','),
          series: [
              nepSousQte.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxQte,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartSousQteBleBle', dataSales, optionsSales, responsiveSales);

      var dataSales = {
          labels: dates.split(','),
          series: [
              nepSousRev.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxRev,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartSousXofBleBle', dataSales, optionsSales, responsiveSales);
    },

    initChartistGraphSousIfoh: function(dates, nafSousQte, maxQte, nafSousRev, maxRev){

        var dataSales = {
            labels: dates.split(','),
            series: [
                nafSousQte.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxQte,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartSousQteIfoh', dataSales, optionsSales, responsiveSales);

        var dataSales = {
            labels: dates.split(','),
            series: [
                nafSousRev.split(',')
            ]
        };

        var optionsSales = {
            lineSmooth: false,
            low: 0,
            high: maxRev,
            showArea: true,
            height: "245px",
            axisX: {
                showGrid: false,
            },
            axisY: {
                offset: 100
            },
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 3
            }),
            showLine: true,
            showPoint: false,
        };

        var responsiveSales = [
            ['screen and (max-width: 640px)', {
                axisX: {
                labelInterpolationFnc: function (value) {
                    return value[0];
                }
                }
            }]
        ];

        Chartist.Line('#chartSousXofIfoh', dataSales, optionsSales, responsiveSales);
    },

    initChartistGraphPayBleble: function(dates, nepPayQte, maxQte, nepPayRev, maxRev){

      var dataSales = {
          labels: dates.split(','),
          series: [
              nepPayQte.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxQte,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartPayQteBleble', dataSales, optionsSales, responsiveSales);

      var dataSales = {
          labels: dates.split(','),
          series: [
              nepPayRev.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxRev,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartPayXofBleble', dataSales, optionsSales, responsiveSales);
  },

  initChartistGraphPayIfoh: function(dates, nafPayQte, maxQte, nafPayRev, maxRev){

      var dataSales = {
          labels: dates.split(','),
          series: [
              nafPayQte.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxQte,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartPayQteIfoh', dataSales, optionsSales, responsiveSales);

      var dataSales = {
          labels: dates.split(','),
          series: [
              nafPayRev.split(',')
          ]
      };

      var optionsSales = {
          lineSmooth: false,
          low: 0,
          high: maxRev,
          showArea: true,
          height: "245px",
          axisX: {
              showGrid: false,
          },
          axisY: {
              offset: 100
          },
          lineSmooth: Chartist.Interpolation.simple({
              divisor: 3
          }),
          showLine: true,
          showPoint: false,
      };

      var responsiveSales = [
          ['screen and (max-width: 640px)', {
              axisX: {
              labelInterpolationFnc: function (value) {
                  return value[0];
              }
              }
          }]
      ];

      Chartist.Line('#chartPayXofIfoh', dataSales, optionsSales, responsiveSales);
  },


}
