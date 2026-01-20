let requiredParent = $('input[required], select[required]').parent();
let requiredLabel = requiredParent.find('label');
requiredLabel.append('<small style="color:#E04562;"> *</small>');