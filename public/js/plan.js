initializeWorkTypeChange = () => {
	document.querySelector("#type").addEventListener('change', function(evt) {
		let element = createHtmlElement({ tag: "a" });
		element.dataset.url = evt.target.selectedOptions[0].dataset.url;
		CallForshowTable(element);
	});
}


initializeCalenderevent = () => {
	document.querySelectorAll(".calenderevent").forEach((ele, i, arr) => {
		ele.addEventListener('click', function(evt) {
			let element = createHtmlElement({ tag: "a" });
			element.dataset.url = evt.currentTarget.dataset.url;
			window.sessionStorage.setItem("url", evt.currentTarget.dataset.url);
			CallForshowTable(element);
		});
	});

}

let visitableChangeFunction = checkbox => {
	let visitableUl = checkbox.parentNode.parentNode;
	let allChecked = false;
	let allUnChecked = false;
	visitableUl.querySelectorAll("input").forEach(e => {
		if (e.checked) {
			allChecked = true;
		} else {
			allUnChecked = true;
		}
	});
	let visitabletypeCheckbox = checkbox.parentNode.parentNode.parentNode.querySelector(".visitabletype");
	let locationInput = checkbox.parentNode.parentNode.parentNode.parentNode.parentNode.firstChild.firstChild.querySelector("input");
	if (allChecked && allUnChecked) {
		visitabletypeCheckbox.checked = false;
		visitabletypeCheckbox.indeterminate = true;
	} else if (!allChecked && allUnChecked) {
		visitabletypeCheckbox.checked = false;
		visitabletypeCheckbox.indeterminate = false;
	} else if (allChecked && !allUnChecked) {
		visitabletypeCheckbox.checked = true;
		visitabletypeCheckbox.indeterminate = false;
	}


	let allChecked1 = false;
	let allUnChecked1 = false;
	let allIndeterminate = false;
	checkbox.parentNode.parentNode.parentNode.parentNode.parentNode.querySelectorAll(".visitabletype").forEach(e => {
		if (e.checked) {
			allChecked1 = true;
		} else {
			if (e.indeterminate) {
				allIndeterminate = true;
			}
			else {
				allUnChecked1 = true;
			}
		}
	});
	if (allChecked1 && allUnChecked1) {
		locationInput.checked = false;
		locationInput.indeterminate = true;
	} else if (!allChecked1 && allUnChecked1 && allIndeterminate) {

		locationInput.checked = false;
		locationInput.indeterminate = true;
	} else if (!allChecked1 && allUnChecked1 && !allIndeterminate) {

		locationInput.checked = false;
		locationInput.indeterminate = false;
	} else if (allChecked1 && !allUnChecked1 && allIndeterminate) {
		locationInput.checked = false;
		locationInput.indeterminate = true;
	}
	else if (!allChecked1 && !allUnChecked1 && allIndeterminate) {
		locationInput.checked = false;
		locationInput.indeterminate = true;
	}
	else if (allChecked1 && !allUnChecked1 && !allIndeterminate) {
		locationInput.checked = true;
		locationInput.indeterminate = false;
	}
};

initialiseSelectField = (mainContent) => {

	var storeDatalocplan = mainContent.plans.locplan;
	// var count=0;
	for (const key in storeDatalocplan) {
		if (Object.hasOwnProperty.call(storeDatalocplan, key)) {
			const element = storeDatalocplan[key];

			for (const key in element.visitables) {
				if (Object.hasOwnProperty.call(element.visitables, key)) {
					const elementvisitables = element.visitables[key];
					if (elementvisitables.class.indexOf("Chemist") > -1) {
						let checkbox = document.querySelector("#FieldWorkList input[id*='chemist'][value='" + element.location_id + "_" + elementvisitables.id + "']");
                        dataName = (mainContent.type == 'reportDateForm')?"chemist_id":"";
                        selectVisitable(checkbox,dataName);
					}else if (elementvisitables.class.indexOf("Doctor") > -1 ){
						let checkbox = document.querySelector("#FieldWorkList input[id*='doc'][value='" + element.location_id + "_" + elementvisitables.id + "']");
                        dataName = (mainContent.type == 'reportDateForm')?"visitable_id":"";
                        selectVisitable(checkbox,dataName);
                    }else if(elementvisitables.class.indexOf("Cip") > -1) {
						let checkbox = document.querySelector("#FieldWorkList input[id*='cip'][value='" + element.location_id + "_" + elementvisitables.id + "']");
                        dataName = (mainContent.type == 'reportDateForm')?"visitable_id":"";
                        selectVisitable(checkbox,dataName);
					}


				}
			}

		}
	}
}

let selectVisitable = (checkbox, dataName) =>{
    if (checkbox != null) {
        checkbox.checked = true;
        visitableChangeFunction(checkbox);
        if(dataName !==''){
            let tr = document.querySelector("tr[data-name*='"+dataName+"'][data-value='"+checkbox.value+"']");
            tr.style="display:table-row";
        }
    }

};


let visitableClicked = (evt) => {
	visitableChangeFunction(evt.currentTarget);
};

initialiseHideShow = () => {
	document.querySelectorAll(".locationLi").forEach(element => {
		element.addEventListener('click', function(evt) {
			button_area = evt.currentTarget;
			if (button_area.classList.contains('show')) {
				button_area.classList.remove('show');
			} else {
				document.querySelectorAll(".locationLi.show").forEach(ele => {
					ele.classList.remove("show");
				});
				button_area.classList.add('show');
			}
		});
	});
	document.querySelectorAll(".visitable,.VisibleNameLi,.visitabletype").forEach(element => {
		element.addEventListener('click', function(evt) {
			evt.stopPropagation();
		});
	});
	document.querySelectorAll(".location").forEach(element => {
		element.addEventListener('click', function(evt) {
			evt.stopPropagation();
			let checkbox = evt.currentTarget;
			let locationLi = checkbox.parentNode.parentNode.parentNode;
			if (!locationLi.classList.contains('show')) {
				document.querySelectorAll(".locationLi.show").forEach(ele => {
					ele.classList.remove("show");
				});
				locationLi.classList.add('show');
			}
		});
	});
	document.querySelectorAll(".location").forEach(element => {
		element.addEventListener('change', function(evt) {
			evt.stopPropagation();
			let input = evt.currentTarget;
			input.parentNode.parentNode.parentNode.querySelectorAll("input").forEach(ele => {
				ele.checked = input.checked;
				ele.indeterminate = false;
			});
		});
	});


	document.querySelectorAll(".visitabletype,.visitabletypename").forEach(element => {
		element.addEventListener('change', (evt) => {
			evt.stopPropagation();
			let input = evt.currentTarget;
			input.parentNode.querySelectorAll("input").forEach(ele => {
				ele.checked = input.checked;
				ele.indeterminate = false;
			});

			let allChecked = false;
			let allUnChecked = false;
			input.parentNode.parentNode.querySelectorAll("input").forEach(ele => {
				if (ele.checked) {
					allChecked = true;
				} else {
					allUnChecked = true;
				}
			});
			let locationInput = input.parentNode.parentNode.parentNode.firstChild.firstChild.querySelector("input");
			if (allChecked && allUnChecked) {
				locationInput.checked = false;
				locationInput.indeterminate = true;
			} else if (!allChecked && allUnChecked) {
				locationInput.checked = false;
				locationInput.indeterminate = false;
			} else if (allChecked && !allUnChecked) {
				locationInput.checked = true;
				locationInput.indeterminate = false;
			}

		});
	});
	document.querySelectorAll(".visitable,.VisibleName").forEach(element => {
		element.addEventListener('change', visitableClicked);
	});
};
function planContent(mainContent) {

	document.getElementById("mainSection").innerHTML = '';
	var header = createHtmlElement({ tag: "header", className: 'mainHeader' });
	var div = createHtmlElement({ tag: "div", className: 'breadcrumbs' });
	var span = createHtmlElement({ tag: "span", innerText: 'Dashboard', className: 'sidebar_item' });
	span.dataset.url = mainContent.dashboardUrl;
	div.appendChild(span);
	var span = createHtmlElement({ tag: "span", innerText: ' > Plan', });
	div.appendChild(span);
	header.appendChild(div);
	var main = document.getElementById("mainSection");
	main.className = 'mainfortable';
	document.querySelector("#mainSection").appendChild(header);



	var left_section = createHtmlElement({ tag: "section", className: "left_section" });
	var calenderTable = createHtmlElement({ tag: "table", id: "calenderTable" });
	var thead = createHtmlElement({ tag: "thead" });
	var tr = createHtmlElement({ tag: "tr" });
	var th = createHtmlElement({ tag: "th", className: "preCalenderIcon calenderevent" });
	th.dataset.url = mainContent.preMnUrl;
	tr.appendChild(th);
	var th = createHtmlElement({ tag: "th", innerText: mainContent.month + ", " + mainContent.year });
	th.colSpan = "5";
	tr.appendChild(th);
	var th = createHtmlElement({ tag: "th", className: "nextCalenderIcon calenderevent" });
	th.dataset.url = mainContent.nextMnUrl;
	tr.appendChild(th);
	thead.appendChild(tr);
	var tr = createTableHeader(['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun']);
	thead.appendChild(tr);
	calenderTable.appendChild(thead);
	var tbody = createHtmlElement({ tag: "tbody", id: "calender" });
	calenderTable.appendChild(tbody);


	left_section.appendChild(calenderTable);

	document.querySelector('#mainSection').appendChild(left_section);


}
function showPlanFormData(mainContent) {
	let form = createHtmlElement({ tag: "form", id: "planForm", className: 'formDiv grid', style: 'text-align:center;' });
	form.appendChild(createHtmlElement({ tag: "label", innerText: 'Date : ' + ((mainContent.plans != undefined) ? mainContent.plans.showdate : mainContent.showdate), style: 'grid-column: 1 / 3;' }));
	form.appendChild(createHtmlElement({ tag: "input", value: ((mainContent.plans != undefined) ? mainContent.plans.date : mainContent.date), id: "plan_date", name: "plan_date", type: "hidden", disabled: (mainContent.view=='admin')? 'true' :'false' }));
	form.appendChild(createHtmlElement({ tag: "input", disabled: '', name: "checked", type: "hidden", disabled: (mainContent.view=='admin')? 'true' :'false' }));
	form.appendChild(createFieldSet({ tag: "select", value: ((mainContent.plans != undefined) ? mainContent.plans.field : ''), id: "type", name: "type_id", innerText: "Work Type", list: mainContent.works , disabled: (mainContent.view=='admin')? 'true' :'false'}));
	form.appendChild(createFieldSet({ tag: "select", value: ((mainContent.plans != undefined) ? mainContent.plans.duration : ''), id: "duration", name: "duration", innerText: "Duration", list: mainContent.durations , disabled: (mainContent.view=='admin')? 'true' :'false'}));


	var div = createHtmlElement({ tag: "div", id: 'PopUpForm' });

	var header = createHtmlElement({ tag: "header", id: "FormHeader", className: "grid" });
	var img = createHtmlElement({ tag: "img", src: 'image/close.svg', id: 'PopUpClose' });
	var header1 = createHtmlElement({ tag: "h3", innerText: ((mainContent.plans == undefined) ? "Add New Plan Details" : 'Edit Plan Details') });
	header.appendChild(header1);
	header.appendChild(img);
	div.appendChild(header);

	var fieldDetails = createHtmlElement({ tag: "div", id: 'FieldDetails', style: "grid-column: 1 / 3;" });
	if (mainContent.adminHQ != undefined) {
		fieldDetails.appendChild(createFieldSet({ tag: "select", value: '', id: "location_id", name: "location_id", innerText: "Location", list: [mainContent.adminHQ] }));

	}
	form.appendChild(fieldDetails);
     if(mainContent.view=='admin')
        {
            if(mainContent.plans.status==null)
            {
                var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;display: flex;" });
                    var input = createHtmlElement({ tag: "button", type: 'button', className: 'PopUpButton', innerText: 'Approve', });
                    input.dataset.url=mainContent.statusUrl+'/1';
                    input.dataset.csrf = mainContent.csrf;
                    divInner.appendChild(input);

                    var input = createHtmlElement({ tag: "button", type: 'button', className: 'PopUpButton', innerText: 'Reject', });
                    input.dataset.url=mainContent.statusUrl+'/0';
                    input.dataset.csrf = mainContent.csrf;
                    divInner.appendChild(input);
                form.appendChild(divInner);

            }
            if(mainContent.plans.status==1)
            {
                var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                    divInner.appendChild(createFieldSet({ tag: "input", value: 'Approved', id: 'cost', name: 'cost', innerText: 'Plan Status' , disabled: (mainContent.view=='admin')? 'true' :'false'}));
                form.appendChild(divInner);
            }
            if(mainContent.plans.status==0)
            {
                var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                    divInner.appendChild(createFieldSet({ tag: "input", value: 'Rejected', id: 'cost', name: 'cost', innerText: 'Plan Status' , disabled: (mainContent.view=='admin')? 'true' :'false'}));
                form.appendChild(divInner);
            }

        }else{
            if(mainContent.plans!=undefined){
                if(mainContent.plans.status==1)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Approved', id: 'cost', name: 'cost', innerText: 'Plan Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
                if(mainContent.plans.status==0)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Rejected', id: 'cost', name: 'cost', innerText: 'Plan Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
                if(mainContent.plans.status==null)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Pending', id: 'cost', name: 'cost', innerText: 'Plan Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
            }

        if (!mainContent.disabled) {
            var input = createHtmlElement({ tag: "button", type: 'button', className: 'PopUpButton', innerText: ((mainContent.plans == undefined) ? "Save" : 'Update'), });
            input.dataset.url = ((mainContent.plans != undefined) ? mainContent.plans.url : (mainContent.plans != undefined) ? mainContent.reports.url : mainContent.url);
            // ((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
            input.dataset.csrf = mainContent.csrf;
            form.appendChild(input);
        }

	}
    // var input = createHtmlElement({ tag: "button", type: 'button', className: 'PopUpButton', innerText: ((mainContent.plans == undefined) ? "Save" : 'Update'), });
    // input.dataset.url = ((mainContent.plans == undefined) ? mainContent.url : mainContent.plans.url);
    // input.dataset.csrf = mainContent.csrf;
    // form.appendChild(input);

	div.appendChild(form);
	document.getElementsByTagName("body")[0].appendChild(div);
}

function fieldDetailsContent(mainContent) {
	let div = createHtmlElement({ tag: "div" });

	var casefield = '';
	// for (let index = 0; index < mainContent.content.length; index++) {
		const element1 = mainContent.content.form_items;
		for (const key in element1) {
			if (Object.hasOwnProperty.call(element1, key)) {
				const element = element1[key];
				switch (key) {
					case "multilocation":
						div.appendChild(createMultiLocations(element,mainContent.view));
						break;
					case "adminHQ":
						for (let index = 0; index < element.count; index++) {
							div.appendChild(createFieldSet({ tag: "select", value: '', id: "location_id", name: "location_id", innerText: "Location", list: [element.value], disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "allPlanLocation":
						for (let index = 0; index < element.count; index++) {
							var id = "location_id";
							var name = "location_id";
							var innerText = "Location";
							var value = ((mainContent.plans == undefined) ? '' : mainContent.plans.locplan[0].location_id);
							if (mainContent.content.field == "3") {
                                div.className = 'grid';
								if (index == 1) {
									id = "location_idTo";
									name = "location_idTo";
									innerText = "To Location";
									var value = ((mainContent.plans !== undefined) ?((mainContent.plans.locplan[1].transit == "to")?mainContent.plans.locplan[1].location_id:mainContent.plans.locplan[0].location_id): '');
								}
								else if (index == 0) {
									id = "location_idFrom";
									name = "location_idFrom";
									innerText = "From Location";
									var value = ((mainContent.plans !== undefined) ?((mainContent.plans.locplan[1].transit == "to")?mainContent.plans.locplan[0].location_id:mainContent.plans.locplan[1].location_id): '');
								}
							}
							div.appendChild(createFieldSet({ tag: "select", value: value, id: id, name: name, innerText: innerText, list: element.value, disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "allDoctorLocation":
						for (let index = 0; index < element.count; index++) {
							div.appendChild(createFieldSet({ tag: "select", value: ((mainContent.plans == undefined) ? mainContent.content.selected_location.id : mainContent.plans.locplan[0].location_id), id: "location_id", name: "location_id", innerText: "Location", list: element.value , disabled: (mainContent.view=='admin')? 'true' :'false'}));
						}
						casefield = "allDoctorLocation";
						break;
					case "allDoctor":
						for (let index = 0; index < element.count; index++) {
                            var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[index].visitables[0].id : '');
							div.appendChild(createFieldSet({ tag: "select", value: value, id: "visitable_id", name: "visitable_id", innerText: "Doctor", list: element.value , disabled: (mainContent.view=='admin')? 'true' :'false'}));
						}
						break;
					default:
						break;
				}

			}
		}
	// }
	document.getElementById('FieldDetails').innerHTML = '';

	document.getElementById('FieldDetails').appendChild(div);
	if (casefield == "allDoctorLocation") {
		document.querySelector("#location_id").addEventListener('change', function(evt) {
			CallForshowTable(evt.target.selectedOptions[0]);
		});

		if (mainContent.plans == undefined) {
			CallForshowTable(document.querySelector("#location_id").selectedOptions[0]);
		}
		else if (mainContent.plans.locplan[0].visitables[0] != undefined) {
			document.querySelector("#visitable_id").dataset.selectedOptions = mainContent.plans.locplan[0].visitables[0].id;
		}


	}
}
function locationDoctorData(mainContent) {
	let select = document.getElementById('visitable_id')
	select.innerHTML = '';
	for (const key in mainContent.Doctors) {
		if (Object.hasOwnProperty.call(mainContent.Doctors, key)) {
			object = mainContent.Doctors;
			const element = object[key];
			let optionData = { tag: "option", value: element.id, innerText: element.name };
			if (select.dataset.selectedOptions !== undefined && element.id == select.dataset.selectedOptions) {
				optionData.selected = "1";
			}
			var option = createHtmlElement(optionData);
			if (element.editUrl !== undefined) {
				option.dataset.url = element.editUrl;
			}
			select.appendChild(option);

		}
	}
}

let createMultiLocations = (element,view) => {
	let outerUL = createHtmlElement({ tag: "ul", id:"FieldWorkList" });
	let visitableCounter = 0;
	let chemistCounter = 0;
	for (const i in element.value) {
		let locationData = element.value[i];
		if (locationData.doc.length > 0 || locationData.cip.length > 0 || locationData.chemist.length > 0) {
			let locationLi = createHtmlElement({ tag: "li", className: "locationLi list" });
			let gridDiv = createHtmlElement({ tag: "div", className: "grid" });
			let firstdiv = createHtmlElement({ tag: "div", });
			let checkbox = createHtmlElement({ tag: "input", type: "checkbox", id: "location" + locationData['id'], className: "location" , disabled: (view=='admin')? 'true' :'false'});
			firstdiv.appendChild(checkbox);
			let label = createHtmlElement({ tag: "label", for: "location" + locationData['id'], innerText: locationData['name'] });
			firstdiv.appendChild(label);
			gridDiv.appendChild(firstdiv);
			let img = createHtmlElement({ tag: "span", className: 'downArrow' });
			gridDiv.appendChild(img);
			locationLi.appendChild(gridDiv);
			outerUL.appendChild(locationLi);
			let visitableUL = createHtmlElement({ tag: "ul",className:"ulbackground"});

			if (locationData.doc.length > 0) {
				let docLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi doctorli list" });
				let checkbox = createHtmlElement({ tag: "input", type: "checkbox", disabled: (view=='admin')? 'true' :'false', className: "visitabletype", id: 'doctor' + locationData['id'] });
				docLi.appendChild(checkbox);
				let label = createHtmlElement({ tag: "label", innerText: 'Doctor', className: "visitabletypename", for: ('doctor' + locationData['id']) });
				docLi.appendChild(label);
				visitableUL.appendChild(docLi);
				let visitabledocUL = createHtmlElement({ tag: "ul" });
				for (const ii in locationData.doc) {
					let doc = locationData.doc[ii];
					let docLi = createHtmlElement({ tag: "li", className: "VisibleNameLi list" });
					let checkbox = createHtmlElement({ tag: "input", value: doc['value'], name: "visitable_id[" + visitableCounter + "]", type: "checkbox", id: "doc" + doc['id'], className: "visitable" , disabled: (view=='admin')? 'true' :'false'});
					docLi.appendChild(checkbox);
					let label = createHtmlElement({ tag: "label", className: "VisibleName", for: "doc" + doc['id'], innerText: doc['name'] + ' ( ' + doc.speciality + ' Specialities ) - ' + doc.phone })
					docLi.appendChild(label);
					visitabledocUL.appendChild(docLi);
					visitableCounter++;
				}
				docLi.appendChild(visitabledocUL);
				locationLi.appendChild(visitableUL);
			}
			if (locationData.cip.length > 0) {
				// let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
				let cipLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi cipLi list" });
				let checkbox = createHtmlElement({ tag: "input", type: "checkbox", className: "visitabletype", disabled: (view=='admin')? 'true' :'false', id: 'cipheading' + locationData['id'] });
				cipLi.appendChild(checkbox);
				let label = createHtmlElement({ tag: "label", innerText: 'Cip', className: "visitabletypename", for: 'cipheading' + locationData['id'] });
				cipLi.appendChild(label);
				visitableUL.appendChild(cipLi);
				let visitablecipUL = createHtmlElement({ tag: "ul" });
				for (const iii in locationData.cip) {
					let cip = locationData.cip[iii];
					let cipLi = createHtmlElement({ tag: "li", className: "VisibleNameLi list" });
					let checkbox = createHtmlElement({ tag: "input", value: cip['value'], name: "visitable_id[" + visitableCounter + "]", type: "checkbox", disabled: (view=='admin')? 'true' :'false', id: "cip" + cip['id'], className: "visitable" });
					cipLi.appendChild(checkbox);
					let label = createHtmlElement({ tag: "label", className: "VisibleName", for: "cip" + cip['id'], innerText: cip['name'] + ' ( ' + cip.associated_hospital + ' Hospital ) - ' + cip.phone })
					cipLi.appendChild(label);
					visitablecipUL.appendChild(cipLi);
					visitableCounter++;
				}
				cipLi.appendChild(visitablecipUL);
				locationLi.appendChild(visitableUL);
			}
			if (locationData.chemist.length > 0) {
				// let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
				let chemistLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi cipLi list" });
				let checkbox = createHtmlElement({ tag: "input", type: "checkbox", disabled: (view=='admin')? 'true' :'false', className: "visitabletype", id: 'cipheading' + locationData['id'] });
				chemistLi.appendChild(checkbox);
				let label = createHtmlElement({ tag: "label", innerText: 'Chemist', className: "visitabletypename", for: 'cipheading' + locationData['id'] });
				chemistLi.appendChild(label);
				visitableUL.appendChild(chemistLi);
				let visitablecipUL = createHtmlElement({ tag: "ul" });
				for (const iii in locationData.chemist) {
					let chemist = locationData.chemist[iii];
					let chemistLi = createHtmlElement({ tag: "li", className: "VisibleNameLi list" });
					let checkbox = createHtmlElement({ tag: "input", value: chemist['value'], name: "chemist_id[" + chemistCounter + "]", type: "checkbox", disabled: (view=='admin')? 'true' :'false', id: "chemist" + chemist['id'], className: "visitable" });
					chemistLi.appendChild(checkbox);
					let label = createHtmlElement({ tag: "label", className: "VisibleName", for: "chemist" + chemist['id'], innerText: chemist['name'] + ' ( ' + chemist.contact_person + ' ) - ' + chemist.phone })
					chemistLi.appendChild(label);
					visitablecipUL.appendChild(chemistLi);
					chemistCounter++;
				}
				chemistLi.appendChild(visitablecipUL);
				locationLi.appendChild(visitableUL);
			}
		}
	}
	return outerUL;
};

function showPlanTable(mainContent) {
	// console.log(mainContent);

	var header = createHtmlElement({ tag: "header", className: 'mainHeader' });
	var div = createHtmlElement({ tag: "div", className: 'breadcrumbs' });
	var span = createHtmlElement({ tag: "span", innerText: 'Dashboard', className: 'sidebar_item' });
	span.dataset.url = mainContent.dashboardUrl;
	div.appendChild(span);
	var span = createHtmlElement({ tag: "span", innerText: ' > View Plan', });
	div.appendChild(span);
	var h1 = createHtmlElement({ tag: "h1", className: 'main_table_header', innerText: 'Plan List' });
	header.appendChild(div);
	header.appendChild(h1);

	var main = document.getElementById("mainSection");
	main.className = 'mainfortable';
	document.getElementById("mainSection").innerHTML = '';
	document.querySelector("#mainSection").appendChild(header);

	var div = createHtmlElement({ tag: "div", className: 'tableSearchArea gridreport' });
	report_data_url = mainContent.url;
	var fieldset = createHtmlElement({ tag: "fieldset", className: "tableSelectHeading grid" });
	var h3 = createHtmlElement({ tag: "h4", innerText: "Employee : " });
	fieldset.appendChild(h3)
	var employeeSelect = createHtmlElement({ tag: "select", name: "employee", value: mainContent.employees.selected, className: "tableSelectBox" });
	let employee = mainContent.employees.employees;
	for (const key in employee) {
		if (key != "selected") {
			let optionData = { tag: "option", value: key, innerText: employee[key].name };
			if (employee.selected != null && key == employee.selected.id) {
				optionData.selected = "selected";
			}
			var option = createHtmlElement(optionData);
            option.dataset.url=employee[key].url;
			employeeSelect.appendChild(option);
		}
	}
	employeeSelect.dataset.url = mainContent.url;
	fieldset.appendChild(employeeSelect);
	div.appendChild(fieldset);


	var fieldset = createHtmlElement({ tag: "fieldset", className: "tableSelectHeading grid" });
	var h3 = createHtmlElement({ tag: "h4", innerText: "Month-Year : " });
	fieldset.appendChild(h3)
	var monthYearSelect = createHtmlElement({ tag: "select", name: "month_year", value: ((mainContent.planMonthYears == undefined) ? "" : mainContent.planMonthYears.selected), className: "tableSelectBox" });
	if (mainContent.planMonthYears != undefined) {
		let monthYear = mainContent.planMonthYears.dates;
		for (const key in monthYear) {
			if (Object.hasOwnProperty.call(monthYear, key)) {
				let optionData = { tag: "option", value: monthYear[key], innerText: monthYear[key] };
				if (monthYear[key] == mainContent.planMonthYears.selected) {
					optionData.selected = "selected";
				}
				var option = createHtmlElement(optionData);
				monthYearSelect.appendChild(option);
				monthYearSelect.dataset.url = mainContent.url;
			}
		}
	}
	else {
		monthYearSelect.appendChild(createHtmlElement({ tag: "option", innerText: 'Choose Employee First' }));
	}


	fieldset.appendChild(monthYearSelect);
	div.appendChild(fieldset);


	// var fieldset = createHtmlElement({ tag: "fieldset", className: "tableSelectHeading grid" });
	// var h3 = createHtmlElement({ tag: "h4", innerText: "Day : " });
	// fieldset.appendChild(h3)
	// var daySelect = createHtmlElement({ tag: "select", name: "selected_date", value: ((mainContent.planDates == undefined) ? "" : mainContent.planDates.selected), className: "tableSelectBox" });
	// if (mainContent.planDates != undefined) {
	// 	let day = mainContent.planDates.dates;
	// 	var flag = 0;
	// 	for (const key in day) {
	// 		if (Object.hasOwnProperty.call(day, key)) {
	// 			let optionData = { tag: "option", value: day[key], innerText: day[key] };
	// 			if (day[key] == mainContent.planDates.selected) {
	// 				optionData.selected = true;
	// 				flag = 1;
	// 			}
	// 			var option = createHtmlElement(optionData);
	// 			daySelect.appendChild(option);
	// 		}
	// 	}
	// 	if (flag == 0) {
	// 		let optionData = { tag: "option", value: mainContent.planDates.selected, innerText: mainContent.planDates.selected };
	// 		optionData.selected = true;
	// 		optionData.disabled = true;
	// 		var option = createHtmlElement(optionData);
	// 		daySelect.appendChild(option);
	// 	}
	// 	daySelect.dataset.url = mainContent.url;
	// }
	// else {
	// 	daySelect.appendChild(createHtmlElement({ tag: "option", innerText: 'Choose Employee First' }));
	// }
	// fieldset.appendChild(daySelect);
	// div.appendChild(fieldset);
	document.querySelector("#mainSection").appendChild(div);
	var table = createHtmlElement({
		tag: "table",
		id: "ViewReportTable",
		className: 'table',
	});
	var thead = createHtmlElement({ tag: "thead" });
	var tr = createTableHeader(['#','Date', 'Work Type', 'Duration','status','view'])
	thead.appendChild(tr);
	table.appendChild(thead);
	var tbody = createHtmlElement({ tag: "tbody" });

	if (mainContent.plans != undefined) {
		for (const i in mainContent.plans.plans) {
			let plan = mainContent.plans.plans[i];
			// let medicine='';
			// for (const j in plan.medicines)
			// {
			//     medicine=medicine+plan.medicines[j];

			//     if(j!=plan.medicines.length-1)
			//     {
			//         medicine=medicine+',';
			//     }
			// }
            if(plan.status==null)
            {
                var div = createHtmlElement({ tag: "div" });
                var pending = createHtmlElement({ tag: "span",style:'color: #097005;background: no-repeat center url(../image/pending.svg);width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(pending);

            }
            if(plan.status==1)
            {
                var div = createHtmlElement({ tag: "div" });
                var approve = createHtmlElement({ tag: "span",style:'color: #097005;background: no-repeat center url(../image/check-solid.svg);width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(approve);
            }
            if(plan.status==0)
            {
                var div = createHtmlElement({ tag: "div" });
                var reject = createHtmlElement({ tag: "span",style:'background: no-repeat center url(../image/xmark-solid.svg);color: red;width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(reject);
            }
            // Suz@#$2022~
            //start action
            var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
            img.dataset.url=plan.showUrl;
            //end action
            let showTableData={};
            showTableData.sno=plan.srNo;
            showTableData.Date=plan.date;
            showTableData.Work=plan.field;
            showTableData.Duration=plan.duration + ' Day';
            showTableData.status=div;
            showTableData.view=img;
			// var tr = createTableBody([plan.srNo, plan.field, plan.duration + ' Day',div,img]);
            var tr = createTableBody(showTableData);
			tbody.appendChild(tr);
		}
	}
	if (tbody.children.length == 0) {
		var td = createHtmlElement({ tag: "td", className: 'nullTd', innerText: "No Data Found" });
		td.setAttribute("colspan", 7);
		var tr = createHtmlElement({ tag: "tr" });
		tr.appendChild(td);
		tbody.appendChild(tr);
	}
	table.appendChild(tbody);
	document.querySelector("#mainSection").appendChild(table);
	document.querySelector("#mainSection").appendChild(cretePagination((mainContent.plans == undefined) ? "0" : mainContent.plans));




}
