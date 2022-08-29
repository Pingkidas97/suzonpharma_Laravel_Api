function showReportTable(mainContent) {
	// console.log(mainContent);

	var header = createHtmlElement({ tag: "header", className: 'mainHeader' });
	var div = createHtmlElement({ tag: "div", className: 'breadcrumbs' });
	var span = createHtmlElement({ tag: "span", innerText: 'Dashboard', className: 'sidebar_item' });
	span.dataset.url = mainContent.dashboardUrl;
	div.appendChild(span);
	var span = createHtmlElement({ tag: "span", innerText: ' > View Report', });
	div.appendChild(span);
	var h1 = createHtmlElement({ tag: "h1", className: 'main_table_header', innerText: 'Report List' });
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
			if (mainContent.employees.selected != null && key == mainContent.employees.selected) {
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
	var monthYearSelect = createHtmlElement({ tag: "select", name: "month_year", value: ((mainContent.reportMonthYears == undefined) ? "" : mainContent.reportMonthYears.selected), className: "tableSelectBox" });
	if (mainContent.reportMonthYears != undefined) {
		let monthYear = mainContent.reportMonthYears.dates;
		for (const key in monthYear) {
			if (Object.hasOwnProperty.call(monthYear, key)) {
				let optionData = { tag: "option", value: monthYear[key], innerText: monthYear[key] };
				if (monthYear[key] == mainContent.reportMonthYears.selected) {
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
	// var daySelect = createHtmlElement({ tag: "select", name: "selected_date", value: ((mainContent.reportDates == undefined) ? "" : mainContent.reportDates.selected), className: "tableSelectBox" });
	// if (mainContent.reportDates != undefined) {
	// 	let day = mainContent.reportDates.dates;
	// 	var flag = 0;
	// 	for (const key in day) {
	// 		if (Object.hasOwnProperty.call(day, key)) {
	// 			let optionData = { tag: "option", value: day[key], innerText: day[key] };
	// 			if (day[key] == mainContent.reportDates.selected) {
	// 				optionData.selected = true;
	// 				flag = 1;
	// 			}
	// 			var option = createHtmlElement(optionData);
	// 			daySelect.appendChild(option);
	// 		}
	// 	}
	// 	if (flag == 0) {
	// 		let optionData = { tag: "option", value: mainContent.reportDates.selected, innerText: mainContent.reportDates.selected };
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
	var tr = createTableHeader(['#','Date', 'Work Type', 'Duration', 'Daily Allowance','Travel Allowance','status','view'])
	thead.appendChild(tr);
	table.appendChild(thead);
	var tbody = createHtmlElement({ tag: "tbody" });

	if (mainContent.reports != undefined) {
		for (const i in mainContent.reports.reports) {
			let report = mainContent.reports.reports[i];

            if(report.status==null)
            {
                var div = createHtmlElement({ tag: "div" });
                var pending = createHtmlElement({ tag: "span",style:'color: #097005;background: no-repeat center url(../image/pending.svg);width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(pending);

            }
            if(report.status==1)
            {
                var div = createHtmlElement({ tag: "div" });
                var approve = createHtmlElement({ tag: "span",style:'color: #097005;background: no-repeat center url(../image/check-solid.svg);width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(approve);
            }
            if(report.status==0)
            {
                var div = createHtmlElement({ tag: "div" });
                var reject = createHtmlElement({ tag: "span",style:'background: no-repeat center url(../image/xmark-solid.svg);color: red;width: 1em;height: 1em;display: inline-block;'});
                div.appendChild(reject);
            }
            // Suz@#$2022~
            //start action
            var img =createHtmlElement({tag:"img",src:'image/edit.svg',style:'width:1em',className:'editimg'});
            img.dataset.url=report.showUrl;
            //end action
            let showTableData={};
            showTableData.sno=report.srNo;
            showTableData.Date=report.date;
            showTableData.Work=report.field;
            showTableData.Duration=report.duration + ' Day';
			showTableData.DailyAllowance=report.daily_allowance;
			showTableData.TravelAllowance=report.tr_allowence;
            showTableData.status=div;
            showTableData.view=img;
			// var tr = createTableBody([plan.srNo, plan.field, plan.duration + ' Day',div,img]);
            var tr = createTableBody(showTableData);
			// var tr = createTableBody([report.srNo, report.field, report.duration + ' Day', report.remarks,div,img]);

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
	document.querySelector("#mainSection").appendChild(cretePagination((mainContent.reports == undefined) ? "0" : mainContent.reports));




}


function callForReportUrl(evt) {
	var employee = document.getElementsByName('employee')[0].value;
	var month_year = document.getElementsByName('month_year')[0].value;
	var selected_date = ''/* document.getElementsByName('selected_date')[0].value */;
	var url = report_data_url + '?employee=' + employee + '&month_year=' + month_year + '&selected_date=' + selected_date;
	const myHeaders = new Headers();
	// myHeaders.append('Content-Type', 'application/json');
	myHeaders.append('Authorization', 'Bearer ' + window.sessionStorage.getItem("api-token"));
	myHeaders.append("X-Requested-With", "XMLHttpRequest");

	fetch(url, { headers: myHeaders }).then(function(response) {
		if (!response.ok) {
			throw new Error(`HTTP error! status: ${response.status}`);
		}
		return response.json();
	})
		.then(displayMainSection);
}
function reportContent(mainContent) {

	document.getElementById("mainSection").innerHTML = '';
	var header = createHtmlElement({ tag: "header", className: 'mainHeader' });
	var div = createHtmlElement({ tag: "div", className: 'breadcrumbs' });
	var span = createHtmlElement({ tag: "span", innerText: 'Dashboard', className: 'sidebar_item' });
	span.dataset.url = mainContent.dashboardUrl;
	div.appendChild(span);
	var span = createHtmlElement({ tag: "span", innerText: ' > Report', });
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
function showReportFormData(mainContent) {
	var form = createHtmlElement({ tag: "form", id: "reportForm", className: 'formDiv grid', style: 'text-align:center;' });
	form.appendChild(createHtmlElement({ tag: "label", innerText: 'Date : ' + ((mainContent.plans != undefined) ? mainContent.plans.showdate : (mainContent.reports != undefined) ? mainContent.reports.showdate : mainContent.showdate), style: 'grid-column: 1 / 3;' }));
	form.appendChild(createHtmlElement({ tag: "input", value: ((mainContent.plans != undefined) ? mainContent.plans.date : (mainContent.reports != undefined) ? mainContent.reports.date : mainContent.date), id: "report_date", name: "report_date", type: "hidden", disabled: (mainContent.view=='admin')? 'true' :'false' }));
	form.appendChild(createHtmlElement({ tag: "input", disabled: '', name: "checked", type: "hidden" , disabled: (mainContent.view=='admin')? 'true' :'false' }));
	form.appendChild(createFieldSet({ tag: "select", value: ((mainContent.plans != undefined) ? mainContent.plans.field : (mainContent.reports != undefined) ? mainContent.reports.field : ''), id: "type", name: "type_id", innerText: "Work Type", list: mainContent.works, disabled: (mainContent.view=='admin')? 'true' :'false' }));
	form.appendChild(createFieldSet({ tag: "select", value: ((mainContent.plans != undefined) ? mainContent.plans.duration : (mainContent.reports != undefined) ? mainContent.reports.duration : ''), id: "duration", name: "duration", innerText: "Duration", list: mainContent.durations , disabled: (mainContent.view=='admin')? 'true' :'false' }));


	var div = createHtmlElement({ tag: "div", id: 'PopUpForm' });

	var header = createHtmlElement({ tag: "header", id: "FormHeader", className: "grid" });
	var img = createHtmlElement({ tag: "img", src: 'image/close.svg', id: 'PopUpClose' });
	var header1 = createHtmlElement({ tag: "h3", innerText: ((mainContent.reports == undefined) ? "Add New Report Details" : 'Edit Report Details') });
	header.appendChild(header1);
	header.appendChild(img);
	div.appendChild(header);

	var fieldDetails = createHtmlElement({ tag: "div", id: 'FieldDetails', style: "grid-column: 1 / 3;" });
	if (mainContent.adminHQ != undefined) {
		fieldDetails.appendChild(createFieldSet({ tag: "select", value: '', id: "location_id", name: "location_id", innerText: "Location", list: [mainContent.adminHQ] , disabled: (mainContent.view=='admin')? 'true' :'false' }));

	}
	form.appendChild(fieldDetails);
    if(mainContent.view=='admin')
        {
            if(mainContent.reports.status==null)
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
            if(mainContent.reports.status==1)
            {
                var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                    divInner.appendChild(createFieldSet({ tag: "input", value: 'Approved', id: 'cost', name: 'cost', innerText: 'Report Status' , disabled: (mainContent.view=='admin')? 'true' :'false'}));
                form.appendChild(divInner);
            }
            if(mainContent.reports.status==0)
            {
                var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                    divInner.appendChild(createFieldSet({ tag: "input", value: 'Rejected', id: 'cost', name: 'cost', innerText: 'Report Status' , disabled: (mainContent.view=='admin')? 'true' :'false'}));
                form.appendChild(divInner);
            }
        }else{
            if(mainContent.reports!=undefined){
                if(mainContent.reports.status==1)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Approved', id: 'cost', name: 'cost', innerText: 'Report Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
                if(mainContent.reports.status==0)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Rejected', id: 'cost', name: 'cost', innerText: 'Report Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
                if(mainContent.reports.status==null)
                {
                    var divInner = createHtmlElement({ tag: "div",style:"grid-column: 1 / 3;" });
                        divInner.appendChild(createFieldSet({ tag: "input", value: 'Pending', id: 'cost', name: 'cost', innerText: 'Report Status' , disabled: (mainContent.view=='emp')? 'true' :'false'}));
                    form.appendChild(divInner);
                }
            }

            if (!mainContent.disabled) {
            var input = createHtmlElement({ tag: "button", type: 'button', className: 'PopUpButton', innerText: ((mainContent.reports == undefined) ? "Save" : 'Update'), });
            input.dataset.url = ((mainContent.plans != undefined) ? mainContent.plans.url : (mainContent.reports != undefined) ? mainContent.reports.url : mainContent.url);
            // ((mainContent.plans==undefined)?mainContent.url:mainContent.plans.url);
            input.dataset.csrf = mainContent.csrf;
            form.appendChild(input);
            }
	    }


	div.appendChild(form);
	document.getElementsByTagName("body")[0].appendChild(div);
}

changeWorkTableContent = () => {
	document.querySelectorAll(".location").forEach((inp, i, arr) => {
		inp.addEventListener('change', function(evt) {
			locationValue = evt.currentTarget.value;
			document.querySelectorAll("tr[data-value^='" + locationValue + "']").forEach((tr, i, arr) => {
				if (evt.currentTarget.checked) {
					tr.style = "display:table-row";
				} else {
					tr.style = "display:none";
				}
				showNoFoundRow();
			});

		});

	});
	document.querySelectorAll(".visitabletype").forEach((inp, i, arr) => {
		inp.addEventListener('change', function(evt) {
			evt.currentTarget.parentNode.querySelectorAll("ul input.visitable").forEach((inp, i, arr) => {
				tr = document.querySelector("tr[data-name='" + inp.dataset.name + "'][data-value='" + inp.value + "']");
				if (tr !== undefined) {
					if (evt.currentTarget.checked) {
						tr.style.display = "table-row";
					} else {
						tr.style.display = "none";
					}
					showNoFoundRow();
				}
			});

		});
	});
	document.querySelectorAll(".visitable").forEach((inp, i, arr) => {
		inp.addEventListener('change', function(evt) {
			tr = document.querySelector("tr[data-name='" + evt.currentTarget.dataset.name + "'][data-value='" + evt.currentTarget.value + "']");
			if (tr !== undefined) {
				if (evt.currentTarget.checked) {
					tr.style.display = "table-row";
				} else {
					tr.style.display = "none";
				}
				showNoFoundRow();
			}

		});
	});
	showNoFoundRow();

};
showNoFoundRow = () => {
	if (document.querySelector("#noFoundId") !== null) {
		if (document.querySelectorAll("tr[data-name$='id'][style*='display: table-row']").length == 0) {
			document.querySelector('#noFoundId').style = 'display:table-row';
		} else {
			document.querySelector('#noFoundId').style = 'display:none';
		}
	}

}

function fieldDetailsContentReport(mainContent) {
	let div = createHtmlElement({ tag: "div" });

	var casefield = '';
	// for (let index = 0; index < mainContent.content.length; index++) {
		const element1 = mainContent.content.form_items;
		for (const key in element1) {
			if (Object.hasOwnProperty.call(element1, key)) {
				const element = element1[key];
				switch (key) {
					case "multilocation":
						let multilocation = '';
                        if(mainContent.plans!=undefined)
                        {
                            multilocation=mainContent.plans.locplan;
                        }
                        if(mainContent.reports!=undefined)
                        {
                            multilocation=mainContent.reports.locplan;
                        }
						for (let index = 0; index < element.count; index++) {
							let outerUL = createHtmlElement({ tag: "ul", className: "scrollbar", id:"FieldWorkList" });
							for (const i in element.value) {
								let locationData = element.value[i];
                                if (locationData.doc.length > 0 || locationData.cip.length > 0 || locationData.chemist.length > 0){
                                    let locationLi = createHtmlElement({ tag: "li", className: "locationLi list", style: "background-color:#e6e0e0;" });
                                    let gridDiv = createHtmlElement({ tag: "div", className: "grid" });
                                    var firstdiv = createHtmlElement({ tag: "div", });
                                    var checkbox = createHtmlElement({ tag: "input", value: locationData['id'], name: "location_id[" + i + "]", type: "checkbox", id: "location" + locationData['id'], className: "location" });
                                    firstdiv.appendChild(checkbox);
                                    var label = createHtmlElement({ tag: "label", for: "location" + locationData['id'], innerText: locationData['name'] });
                                    firstdiv.appendChild(label);
                                    gridDiv.appendChild(firstdiv);
                                    var img = createHtmlElement({ tag: "span", className: 'downArrow' });
                                    gridDiv.appendChild(img);
                                    locationLi.appendChild(gridDiv);
                                    outerUL.appendChild(locationLi);
                                    let visitableUL = createHtmlElement({ tag: "ul" });

                                    if (locationData.doc.length > 0) {
                                        let docLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi doctorli list" });
                                        var checkbox = createHtmlElement({ tag: "input", type: "checkbox", className: "visitabletype", id: 'doctor' + locationData['visitable_id'] });
                                        docLi.appendChild(checkbox);
                                        var label = createHtmlElement({ tag: "label", innerText: 'Doctor', className: "visitabletypename", for: ('doctor' + locationData['visitable_id']) });
                                        docLi.appendChild(label);
                                        visitableUL.appendChild(docLi);
                                        let visitabledocUL = createHtmlElement({ tag: "ul" });
                                        for (const ii in locationData.doc) {
                                            let doc = locationData.doc[ii];
                                            var value = locationData['id'] + '_' + doc['id'];
                                            var name = 'visitable_id';
                                            var visitable_id = "doc" + doc['id'];
                                            var innerText = doc['name'] + ' ( ' + doc.speciality + ' Specialities ) - ' + doc.phone;
                                            subLi = CreateCheckboxRow(value, name, visitable_id, innerText, checkCheked(multilocation, "Visitable", value));
                                            visitabledocUL.appendChild(subLi);
                                        }
                                        docLi.appendChild(visitabledocUL);
                                        locationLi.appendChild(visitableUL);
                                    }
                                    if (locationData.cip.length > 0) {

                                        let cipLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi cipLi list" });
                                        var checkbox = createHtmlElement({ tag: "input", type: "checkbox", className: "visitabletype", id: 'cipheading' + locationData['visitable_id'] });
                                        cipLi.appendChild(checkbox);
                                        var label = createHtmlElement({ tag: "label", innerText: 'Cip', className: "visitabletypename", for: 'cipheading' + locationData['visitable_id'] });
                                        cipLi.appendChild(label);
                                        visitableUL.appendChild(cipLi);
                                        let visitablecipUL = createHtmlElement({ tag: "ul" });
                                        for (const iii in locationData.cip) {
                                            let cip = locationData.cip[iii];
                                            var value = locationData['id'] + '_' + cip['id'];
                                            var name = 'visitable_id';
                                            var visitable_id = "cip" + cip['id'];
                                            var innerText = cip['name'] + ' ( ' + cip.associated_hospital + ' Hospital ) - ' + cip.phone;
                                            subLicip = CreateCheckboxRow(value, name, visitable_id, innerText, checkCheked(multilocation, "Visitable", value));
                                            visitablecipUL.appendChild(subLicip);
                                        }
                                        cipLi.appendChild(visitablecipUL);
                                        locationLi.appendChild(visitableUL);
                                    }
                                    if (locationData.chemist.length > 0) {
                                        // let cipUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                                        let chemistLi = createHtmlElement({ tag: "li", className: "VisibleHeaderLi cipLi list" });
                                        var checkbox = createHtmlElement({ tag: "input", type: "checkbox", className: "visitabletype", id: 'cipheading' + locationData['visitable_id'] });
                                        chemistLi.appendChild(checkbox);
                                        var label = createHtmlElement({ tag: "label", innerText: 'Chemist', className: "visitabletypename", for: 'cipheading' + locationData['visitable_id'] });
                                        chemistLi.appendChild(label);
                                        visitableUL.appendChild(chemistLi);
                                        let visitablecipUL = createHtmlElement({ tag: "ul" });
                                        for (const iii in locationData.chemist) {
                                            let chemist = locationData.chemist[iii];
                                            var value = locationData['id'] + '_' + chemist['id'];
                                            var name = 'chemist_id';
                                            var visitable_id = "chemist" + chemist['id'];
                                            var innerText = chemist['name'] + ' ( ' + chemist.contact_person + ' ) - ' + chemist.phone;
                                            subLi = CreateCheckboxRow(value, name, visitable_id, innerText, checkCheked(multilocation, "Chemist", value));
                                            visitablecipUL.appendChild(subLi);
                                        }
                                        chemistLi.appendChild(visitablecipUL);
                                        locationLi.appendChild(visitableUL);
                                    }

                                }
							}
							div.appendChild(outerUL);
						}

                        div.appendChild(createFieldSet({ tag: "input", value:'',type:'hidden', id: 'location_id0', name: 'location_id0'}));

						var tableSection = createHtmlElement({ tag: "div", className: "scrollbar" });
						var table = createHtmlElement({
							tag: "table",
							id: "ReportTable",
							className: 'table ',
							style: "width: 100%;padding-bottom:15px;position:stricy;"
						});
						var thead = createHtmlElement({ tag: "thead", style: "position: sticky;top: 0;" });
						var tr = createTableHeader(['Name', 'Visit / Not Visit','Visit with', 'Medicine', 'Remarks']);
						thead.appendChild(tr);
						table.appendChild(thead);
						var tbody = createHtmlElement({ tag: "tbody", id: 'ReportTableTbody' });
						sr = 0;
						for (let index = 0; index < element.count; index++) {

							for (const i in element.value ){
								let locationData = element.value[i];
								if (locationData.doc.length > 0) {
									for (const ii in locationData.doc) {
										let doc = locationData.doc[ii];
										var value = locationData['id'] + '_' + doc['id'];
										var name = 'Doctor : ' + doc['name'] + ' - ' + locationData['name'];
                                        // if(mainContent.reports!=undefined && locationData['visitable_id']==multilocation.)
										tr = CreateRow(value, name, mainContent.content, sr++, "visitable_id", false /* checkCheked(multilocation, "Visitable", value) */);
										tbody.appendChild(tr);
									}

								}
								if (locationData.cip.length > 0) {
									for (const ii in locationData.cip) {
										let cip = locationData.cip[ii];
										var value = locationData['id'] + '_' + cip['id'];
										var name = 'Cip : ' + cip['name'] + ' - ' + locationData['name'];
										tr = CreateRow(value, name, mainContent.content, sr++, "visitable_id",false /* checkCheked(multilocation, "Visitable", value) */);
										tbody.appendChild(tr);

									}

								}
								if (locationData.chemist.length > 0) {
									for (const ii in locationData.chemist) {
										let chemist = locationData.chemist[ii];
										var value = locationData['id'] + '_' + chemist['id'];
										var name = 'Chemist : ' + chemist['name'] + ' - ' + locationData['name'];
										tr = CreateRow(value, name, mainContent.content, sr++, "chemist_id",false /* checkCheked(multilocation, "Chemist", value) */);
										tbody.appendChild(tr);

									}

								}


							}

						}
						var td = createHtmlElement({ tag: "td", className: 'nullTd', innerText: "No Data Found" });
						td.setAttribute("colspan", 5);
						var tr = createHtmlElement({ tag: "tr", id: "noFoundId", style: "display:none" });
						tr.appendChild(td);
						tbody.appendChild(tr);
						table.appendChild(tbody);
						table.appendChild(createHtmlElement({ tag: "tfoot", style: "position: sticky;top: 0;" }));
						tableSection.appendChild(table);
						div.appendChild(tableSection);
                        // createTableSelection(multilocation, table);
                        casefield ="multilocation";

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
                            var url='';
							var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[0].location_id : (mainContent.reports != undefined) ? mainContent.reports.locplan[0].location_id : '');
							if (mainContent.content.field == "3") {
                                casefield='distancefind';
								div.className = 'grid';
								if (index == 0) {
									id = "location_idTo";
									name = "location_idTo";
									innerText = "To Location";
									var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[0].location_id : (mainContent.reports != undefined) ? mainContent.reports.locplan[0].location_id : '');
                                    url=mainContent.content.url;
								}
								else if (index == 1) {
									id = "location_idFrom";
									name = "location_idFrom";
									innerText = "From Location";
									var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[1].location_id : (mainContent.reports != undefined) ? mainContent.reports.locplan[1].location_id : '');
                                    url=mainContent.content.url;
								}
							}
                            hiddenele=createHtmlElement({ tag: "input", type: "hidden",id:'distanceUrl' })

                            hiddenele.dataset.url=url
                            div.appendChild(hiddenele);
                            select=createFieldSet({ tag: "select", className: "distancefind", value: value, id: id, name: name, innerText: innerText, disabled: (mainContent.view=='admin')? 'true' :'false', list: element.value});

							div.appendChild(select);
						}

						break;
					case "remarks":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.reports != undefined) ? mainContent.reports.remarks : '');
							div.appendChild(createFieldSet({ tag: "textarea", value: value, id: 'remarks', name: 'remarks', innerText: 'Remarks' , disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "purpose":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.reports != undefined) ? mainContent.reports.purpose.purpose : '');
							div.appendChild(createFieldSet({ tag: "textarea", value: value, id: 'purpose', name: 'purpose', innerText: 'Purpose'  , disabled: (mainContent.view=='admin')? 'true' :'false'}));
						}
						break;
					case "noOf":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.reports != undefined) ? mainContent.reports.cme.visit_count : '');
							div.appendChild(createFieldSet({ tag: "input", value: value, id: 'noOf', name: 'noOf', innerText: 'Total no. Of Dr / CIP visited' , disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "cost":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.reports != undefined) ? mainContent.reports.cme.cost : '');
							div.appendChild(createFieldSet({ tag: "input", value: value, id: 'cost', name: 'cost', innerText: 'Cost ( Tentative )' , disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "km":
						for (let index = 0; index < element.count; index++) {
							var value =
                            // (mainContent.reports != undefined) ? mainContent.reports.transit.distance : '';
                            ((mainContent.plans != undefined) ? mainContent.plans.distance : (mainContent.reports != undefined) ? mainContent.reports.transit.distance : '');
							div.appendChild(createFieldSet({ tag: "input", value: value, id: 'km', name: 'km', innerText: 'Km Travelled'  , disabled: (mainContent.view=='admin')? 'true' :'false'}));
						}
						break;
					case "mode":
						for (let index = 0; index < element.count; index++) {
							var value = (mainContent.reports != undefined) ? mainContent.reports.transit.transport_mode : '';
							div.appendChild(createFieldSet({ tag: "input", value: value, id: 'mode', name: 'mode', innerText: 'Mode of Transportation' , disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						break;
					case "allDoctorLocation":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[index].location_id : (mainContent.reports != undefined) ? mainContent.reports.locplan[index].location_id : mainContent.content.selected_location.id);
							div.appendChild(createFieldSet({ tag: "select", value: value, id: "location_id", name: "location_id", innerText: "Location", list: element.value , disabled: (mainContent.view=='admin')? 'true' :'false' }));
						}
						casefield = "allDoctorLocation";
						break;
					case "allDoctor":
						for (let index = 0; index < element.count; index++) {
							var value = ((mainContent.plans != undefined) ? mainContent.plans.locplan[index].location_id : (mainContent.reports != undefined) ? mainContent.reports.locplan[index].visitables[0].id : '');
							div.appendChild(createFieldSet({ tag: "select", value: value, id: "visitable_id", name: "visitable_id", innerText: "Doctor", list: element.value , disabled: (mainContent.view=='admin')? 'true' :'false' }));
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
    if(casefield =="multilocation")
    {
        let multilocation = '';
        if(mainContent.plans!=undefined)
        {
            multilocation=mainContent.plans.locplan;
        }
        if(mainContent.reports!=undefined)
        {
            multilocation=mainContent.reports.locplan;
        }

        createTableSelection(multilocation);
    }
	if (casefield == "allDoctorLocation") {
		document.querySelector("#location_id").addEventListener('change', function(evt) {
			CallForshowTable(evt.target.selectedOptions[0]);
		});

		if (mainContent.plans != undefined) {
			CallForshowTable(document.querySelector("#location_id").selectedOptions[0]);
		}
		document.querySelector("#visitable_id").dataset.selectedOptions =((mainContent.plans != undefined) ? mainContent.plans.locplan[0].visitables[0].id : (mainContent.reports != undefined) ? mainContent.reports.locplan[0].visitables[0].id : '')
        //  mainContent.plans.locplan[0].visitables[0].visitable_id;

	}

    if (casefield == "distancefind") {
		document.querySelectorAll(".distancefind").forEach((ele,i,arr)=>{
            ele.addEventListener('change', findDistance);
        });
	}
}
function CreateRow(value, name, element1, i, dataname, checked) {

	var div = createHtmlElement({ tag: "div", className: "MedicineCheckbox" });
	for (const ii in element1.medicine) {
		let medicine = element1.medicine[ii];
		var fieldsetdiv = createHtmlElement({ tag: "div" });
		var checkbox = createHtmlElement({ tag: "input", value: medicine['id'], name: "medicine_id[" + i + "][" + ii + "]", type: "checkbox", id: "medicine" + medicine['visitable_id'] })
		// if((mainContent.selectLocation!=undefined) && (mainContent.selectLocation.indexOf(medicine['visitable_id']) !== -1)){
		//     checkbox.checked=true;
		// }
		fieldsetdiv.appendChild(checkbox);
		var label = createHtmlElement({ tag: "label", for: "medicine" + medicine['id'], innerText: medicine['name'] })
		fieldsetdiv.appendChild(label);
		div.appendChild(fieldsetdiv);

	}
    var employeeDiv = createHtmlElement({ tag: "div", className: "MedicineCheckbox" });
    for (const ii in element1.employee) {
		let employee = element1.employee[ii];
		var fieldsetdiv = createHtmlElement({ tag: "div" });
		var checkbox = createHtmlElement({ tag: "input", value: employee['id'], name: "employee_id[" + i + "][" + ii + "]", type: "checkbox", id: "employee" + employee['visitable_id'] })
		// if((mainContent.selectLocation!=undefined) && (mainContent.selectLocation.indexOf(medicine['visitable_id']) !== -1)){
		//     checkbox.checked=true;
		// }
		fieldsetdiv.appendChild(checkbox);
		var label = createHtmlElement({ tag: "label", for: "employee" + employee['id'], innerText: employee['name'] })
		fieldsetdiv.appendChild(label);
		employeeDiv.appendChild(fieldsetdiv);

	}
	// form.appendChild(fieldset);
	// }




	var divsection = createHtmlElement({ tag: "div" });
	var vid = createHtmlElement({ tag: "label", type: "text", innerText: name });
	divsection.appendChild(vid);
	var visitable_id = createHtmlElement({ tag: "input", type: "hidden", value: value, name: dataname + "[" + i + "]" });
	divsection.appendChild(visitable_id);


    let showTableData={};
    showTableData.Name=divsection;
    showTableData.Visit=createFieldSet({ tag: "select", value: '', name: "visit_id[" + i + "]",id: "visit_id[" + i + "]", list: element1.visit });
    showTableData.With=employeeDiv;
    showTableData.Medicine=div;
    showTableData.Remarks=	createFieldSet({ tag: "input", value: '', name: "remark_visitables[" + i + "]" });

    var tr = createTableBody(showTableData
    //     [
	// 	divsection,
	// 	createFieldSet({ tag: "select", value: '', name: "visit_id[" + i + "]",id: "visit_id[" + i + "]", list: element1.visit }),
	// 	employeeDiv,div,
	// 	// createFieldSet({tag:"select",value:'',visitable_id:"medicine_id",name:"medicine_id["+i+"]",list:element1.medicine}),
	// 	createFieldSet({ tag: "input", value: '', name: "remark_visitables[" + i + "]" }),
	// ]
    );

	tr.dataset.value = value;
	tr.dataset.name = dataname;
	tr.style = checked ? "display:table-row" : 'display:none;';
	return tr;
}
function CreateCheckboxRow(value1, name1, visitable_id, innerText, checked) {
	let subLi = createHtmlElement({ tag: "li", className: "VisibleNameLi list" });
	var checkbox = createHtmlElement({ tag: "input", value: value1, type: "checkbox", id: visitable_id, className: "visitable" });
	checkbox.dataset.name = name1;
	checkbox.checked = checked;
	subLi.appendChild(checkbox);

	var label = createHtmlElement({ tag: "label", className: "VisibleName", for: visitable_id, innerText: innerText })
	subLi.appendChild(label);
	return subLi;
}
function checkCheked(multilocation,className,value) {
	// let checked = false;
	for (const key in multilocation) {
		if (Object.hasOwnProperty.call(multilocation, key)) {
			const locObj = multilocation[key];
			let locId = locObj.location_id;
			for (const i in locObj.visitables) {
				if (Object.hasOwnProperty.call(locObj.visitables, i)) {
					const visitable = locObj.visitables[i];

					return (locId + "_" + visitable.visitable_id == value && visitable.class.indexOf(className) != -1);
					// break;
				}
			}
			// if (checked) {
			// 	break;
			// }
		}
	}
    return false;
}
function createTableSelection(multilocation) {
	// let checked = false;
	for (const key in multilocation) {
		if (Object.hasOwnProperty.call(multilocation, key)) {
			const locObj = multilocation[key];
			let locId = locObj.location_id;
			for (const i in locObj.visitables) {
				if (Object.hasOwnProperty.call(locObj.visitables, i)) {
					const visitable = locObj.visitables[i];
                    let visitable_id=visitable.id;
                    value=locId + "_" + visitable_id;
                    var className='';
                    if(visitable.class.indexOf('Visitable')!=-1){
                        className='visitable_id';
                    }
                    if(visitable.class.indexOf('Doctor')!=-1){
                        className='visitable_id';
                    }
                    if(visitable.class.indexOf('Cip')!=-1){
                        className='visitable_id';
                    }
                    if(visitable.class.indexOf('Chemist')!=-1){
                        className='chemist_id';
                    }
                    let tr = document.querySelector('tr[data-name="'+className+'"][data-value="'+ value+'"]');
                    tr.style = 'display:table-row';

                    if(visitable.visit!=undefined){
                        tr.querySelector('input[name*="remark_visitables"]').value=visitable.remarks;
                        tr.querySelector('select[name*="visit_id"]').value=visitable.visit;
                        for (const key in visitable.visited_with) {
                            if (Object.hasOwnProperty.call(object, key)) {
                                const element = visitable.visited_with[key];
                                tr.querySelector('input[name*="employee_id"][value="'+element+'"]').checked=true;
                            }
                        }
                        for (const key in visitable.medicines) {
                            if (Object.hasOwnProperty.call(object, key)) {
                                const element = visitable.medicines[key];
                                tr.querySelector('input[name*="medicine_id"][value="'+element+'"]').checked=true;
                            }
                        }
                    }

                    }
					// return (locId + "_" + visitable.visitable_id == value && visitable.class.indexOf(className) != -1);
					// break;
				}
			}
			// if (checked) {
			// 	break;
			// }
		}

	}
// 	return false;
// }
function findDistance()
{
    locationData=document.querySelectorAll(".distancefind");
    if(locationData[0].value==undefined || locationData[1].value==undefined)
    {
        return;
    }
    distanceUrl=document.getElementById('distanceUrl');
    distanceUrl.dataset.url=distanceUrl.dataset.url+'/'+locationData[0].value+'/'+locationData[1].value;
    CallForshowTable(distanceUrl);
}
function showDistance(mainContent)
{
    document.getElementById('km').value=mainContent.distance;
    document.getElementById('distanceUrl').dataset.url=mainContent.url;
}
