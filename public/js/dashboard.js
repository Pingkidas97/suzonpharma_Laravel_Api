function sidebarContainer(mainContent)
{

    var body=document.querySelector('body');
    document.querySelector('body').innerHTML='';
    body.id="dashboardBody";
    var sidebar=createHtmlElement({tag:"section",className:"sidebar"});
        var sidebar_icon=createHtmlElement({tag:"section",className:"sidebar_icon",id:"MenuIcon"});
        sidebar.appendChild(sidebar_icon);

        var dashboard_logo=createHtmlElement({tag:"img",src:"image/suzan_pharma_logo.svg",className:"dashboard_logo"});
        dashboard_logo.alt="Suzan Pharma";
        sidebar.appendChild(dashboard_logo);

        var MenuItems=createHtmlElement({tag:"nav",id:"MenuItems"});
        var sidebarlist=mainContent.sidebar;
            for (let index = 0; index < sidebarlist.length; index++) {
                var element = sidebarlist[index];
                let eleId ="";
                element.name.split(" ").forEach(itm => {
                    eleId+=itm;
                });
                var sidebarContent=createHtmlElement({tag:"a",className:"sidebar_item",id:eleId});
                    if(mainContent.type=="dashboard"){
                        sidebarContent.className='active';
                    }
                    sidebarContent.dataset.url=element.url;
                    var ContentIcon=createHtmlElement({tag:"span",className:"sidebar_icon "+element.iconId});
                    sidebarContent.appendChild(ContentIcon);
                    sidebarContent.appendChild(document.createTextNode(element.name));
                MenuItems.appendChild(sidebarContent);
            }


        sidebar.appendChild(MenuItems);

        var dropdown=createHtmlElement({tag:"section",className:"dropdown",id:"userSection"});
            var UserIcon=createHtmlElement({tag:"span",className:"sidebar_icon",id:"UserIcon"});
            dropdown.appendChild(UserIcon);
            var UserName=createHtmlElement({tag:"span",id:"UserName",innerText:mainContent.name});
            dropdown.appendChild(UserName);
            var ArrowIcon=createHtmlElement({tag:"span",className:"sidebar_icon",id:"ArrowIcon"});
            dropdown.appendChild(ArrowIcon);
            var dropdown_content=createHtmlElement({tag:"nav",className:"dropdown-content"});

            if(mainContent.section=='')
            {
                var My_Profile=createHtmlElement({tag:"a",className:"sidebar_item_sub"});
                My_Profile.dataset.url=mainContent.profileUrl;
                    var ProfileIcon=createHtmlElement({tag:"span",className:"sidebar_icon",id:"ProfileIcon"});
                    My_Profile.appendChild(ProfileIcon);
                    My_Profile.appendChild(document.createTextNode("My Profile"));
                dropdown_content.appendChild(My_Profile);
            }


                var Change_Password=createHtmlElement({tag:"a",className:"sidebar_item_sub_changepassword"});
                Change_Password.dataset.url=mainContent.changePasswordUrl;
                    var ChangepasswordIcon=createHtmlElement({tag:"span",className:"sidebar_icon",id:"ChangepasswordIcon"});
                    Change_Password.appendChild(ChangepasswordIcon);
                    Change_Password.appendChild(document.createTextNode("Change Password"));
                    Change_Password.addEventListener("click", (evt)=>{
                        showChangePasswordFormData({url:evt.currentTarget.dataset.url,csrf:evt.currentTarget.dataset.csrf});
                        closePopUpForm();
                        storePopUpForm();
                    });
                dropdown_content.appendChild(Change_Password);

                var logout=createHtmlElement({tag:"a",className:"sidebar_item_sub",id:"logout"});
                    var LogoutIcon=createHtmlElement({tag:"span",className:"sidebar_icon",id:"LogoutIcon"});
                    logout.dataset.url=mainContent.logoutUrl;
                    logout.appendChild(LogoutIcon);
                    logout.appendChild(document.createTextNode("LogOut"));
                dropdown_content.appendChild(logout);

            dropdown.appendChild(dropdown_content);
        sidebar.appendChild(dropdown);
    document.querySelector('body').appendChild(sidebar);
    var main=createHtmlElement({tag:"main",id:"mainSection"});
    document.querySelector('body').appendChild(main);
}
function dashboardContent(mainContent){
    document.getElementById("mainSection").innerHTML='';
    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    header.appendChild(div);
    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);
    var maindiv = createHtmlElement({tag:"div",style:'display:flex;height:100%;'});

        var left_section=createHtmlElement({tag:"section",className:"left_section"});
        var calenderTable=createHtmlElement({tag:"table",id:"calenderTable"});
            var thead=createHtmlElement({tag:"thead"});
                var tr=createHtmlElement({tag:"tr"});
                var th=createHtmlElement({tag:"th",className:"preCalenderIcon calenderevent"});
                th.dataset.url=mainContent.preMnUrl;
                tr.appendChild(th);
                var th=createHtmlElement({tag:"th",innerText:mainContent.month+", "+mainContent.year});
                th.colSpan="5";
                tr.appendChild(th);
                var th=createHtmlElement({tag:"th",className:"nextCalenderIcon calenderevent"});
                th.dataset.url=mainContent.nextMnUrl;
                tr.appendChild(th);
            thead.appendChild(tr);
                var tr=createTableHeader(['mon','tue','wed','thu','fri','sat','sun']);
            thead.appendChild(tr);
        calenderTable.appendChild(thead);
        var tbody=createHtmlElement({tag:"tbody",id:"calender"});
        calenderTable.appendChild(tbody);


        left_section.appendChild(calenderTable);
        maindiv.appendChild(left_section);
        var right_section=createHtmlElement({tag:"section",className:"right_section"});


        //         //start plan
        //         if(mainContent.planDashboard.length>0){
        //             var planheading=createHtmlElement({tag:"section",className:"breadcrumbs right_section_heading"});
        //             var span = createHtmlElement({tag:"span",innerText:"Today Plan",className:'listheading '});
        //             planheading.appendChild(span);
        //             right_section.appendChild(planheading);
        //             for (const key in mainContent.planDashboard) {
        //                 if (Object.hasOwnProperty.call(mainContent.planDashboard, key)) {
        //                     const element = mainContent.planDashboard[key];

        //                     var span = createHtmlElement({tag:"span",innerText:"Work Type : ",className:'listheadingtag listheading',style:'margin-top:8px;'});
        //                     right_section.appendChild(span);
        //                     var span = createHtmlElement({tag:"span",innerText:element.field,className:' listheading listheadinglist'});
        //                     right_section.appendChild(span);

        //                     var span = createHtmlElement({tag:"span",innerText:"Duration : ",className:'listheadingtag listheading'});
        //                     right_section.appendChild(span);
        //                     var span = createHtmlElement({tag:"span",innerText:element.duration,className:' listheading listheadinglist'});
        //                     right_section.appendChild(span);
        //                     for (const key in element.locplan) {
        //                         if (Object.hasOwnProperty.call(element.locplan, key)) {
        //                             const element12 = element.locplan[key];
        //                             if(element12.transit!=undefined)
        //                             {
        //                                 var span = createHtmlElement({tag:"span",innerText:element12.transit+" Location : ",className:'listheadingtag listheading'});
        //                                 right_section.appendChild(span);
        //                                 var span = createHtmlElement({tag:"span",innerText:element12.location_id,className:' listheading listheadinglist'});
        //                                 right_section.appendChild(span);
        //                             }
        //                             else
        //                             {
        //                                 var span = createHtmlElement({tag:"span",innerText:" Location : ",className:'listheadingtag listheading'});
        //                                 right_section.appendChild(span);
        //                                 var span = createHtmlElement({tag:"span",innerText:element12.location_id,className:' listheading listheadinglist'});
        //                                 right_section.appendChild(span);
        //                                 if(element12.visitables.length!=0){
        //                                     var doc=[];
        //                                     var cip=[];
        //                                     var chemist=[];
        //                                     for (const key in element12.visitables) {
        //                                         if (Object.hasOwnProperty.call(element12.visitables, key)) {
        //                                             const element13 = element12.visitables[key];
        //                                             var table=element13.class;
        //                                             if(table.indexOf('Chemist')!=-1){
        //                                                     chemist=chemist.concat([element13.id]);
        //                                             }
        //                                             if(table.indexOf('Cip')!=-1){
        //                                                 cip=element13.id;
        //                                             }
        //                                             if(table.indexOf('Doctor')!=-1){
        //                                                 doc=element13.id;
        //                                             }

        //                                         }
        //                                     }
        //                                     if(chemist.length>1){
        //                                         var span = createHtmlElement({tag:"span",innerText:"Chemist(s) : ",className:'listheadingtag listheading'});
        //                                         right_section.appendChild(span);
        //                                         for (const key in chemist) {
        //                                             if (Object.hasOwnProperty.call(chemist, key)) {
        //                                                 const element14 = chemist[key];
        //                                                 right_section.appendChild(createHtmlElement({tag:"span",innerText:element14,className:'listheading listheadinglist'}));


        //                                             }
        //                                         }
        //                                     }
        //                                 }
        //                             }

        //                         }
        //                     }
        //                 }
        //             }
        //         }
                //birthday
                let outerUL =createHtmlElement({tag:"ul"});
                let dobLi =createHtmlElement({tag:"li",className:"dobLi list breadcrumbs",style:'color:#f2f2f2'});
                let gridDiv =createHtmlElement({tag:"div",className:"grid"});
                var firstdiv=createHtmlElement({tag:"div",});
                var label=createHtmlElement({tag:"label",innerText:'Upcoming Birthday'});
                firstdiv.appendChild(label);
                gridDiv.appendChild(firstdiv);
                var img=createHtmlElement({tag:"span",className:'downArrow',style:'background-color: #f2f2f2;margin: 2px;'});
                gridDiv.appendChild(img);
                dobLi.appendChild(gridDiv);

                initialiseHideShowDashboard(gridDiv);

                let visitableUL =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                if(mainContent.doctor.length>0){
                    let docLi =createHtmlElement({tag:"li",className:"headingLi"});
                    var label=createHtmlElement({tag:"label",innerText:'Doctor(s) : ',className:"visitabletypename"});
                    docLi.appendChild(label);
                    visitableUL.appendChild(docLi);
                    let visitabledocUL =createHtmlElement({tag:"ul"});
                    for (const ii in mainContent.doctor){
                        let doc=mainContent.doctor[ii];
                        let docLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                        var label=createHtmlElement({tag:"label",className:"listheading listheadinglist",innerText:doc.visitable_name+' - '+new Date(doc.dob).toLocaleDateString('en-IN',{month:'short',day:'2-digit',year:'numeric'}) })
                        docLi.appendChild(label);
                        visitabledocUL.appendChild(docLi);
                    }
                    docLi.appendChild(visitabledocUL);
                    dobLi.appendChild(visitableUL);
                }
                if(mainContent.cip.length>0){
                    let docLi =createHtmlElement({tag:"li",className:"headingLi"});
                    var label=createHtmlElement({tag:"label",innerText:'Cip(s) : ',className:"visitabletypename"});
                    docLi.appendChild(label);
                    visitableUL.appendChild(docLi);
                    let visitabledocUL =createHtmlElement({tag:"ul"});
                        for (const ii in mainContent.cip)
                        {
                            let cip=mainContent.cip[ii];
                            let docLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                var label=createHtmlElement({tag:"label",className:"VisibleName",innerText:cip.visitable_name+' - '+ new Date(cip.dob).toLocaleDateString('en-IN',{month:'short',day:'2-digit',year:'numeric'})});
                                docLi.appendChild(label);
                            visitabledocUL.appendChild(docLi);
                        }
                    docLi.appendChild(visitabledocUL);
                    dobLi.appendChild(visitableUL);
                }
                if(mainContent.cip.length==0 && mainContent.doctor.length==0)
                {

                    let visitableULplan =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                        let workLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                        var label=createHtmlElement({tag:"label",innerText:"No Birthday For This Week",className:"VisibleName",style:'text-transform: capitalize;margin: 2em auto;'});

                        workLi.appendChild(label);
                        visitableULplan.appendChild(workLi);
                        dobLi.appendChild(visitableULplan);
                }

                outerUL.appendChild(dobLi);
                right_section.appendChild(outerUL);

            //anniversary
            let outerULanni =createHtmlElement({tag:"ul"});
            let annLi =createHtmlElement({tag:"li",className:"annLi list breadcrumbs",style:'color:#f2f2f2'});
            let gridDivanni =createHtmlElement({tag:"div",className:"grid"});
            var firstdiv=createHtmlElement({tag:"div",});
            var label=createHtmlElement({tag:"label",innerText:'Upcoming Anniversary'});
            firstdiv.appendChild(label);
            gridDivanni.appendChild(firstdiv);
            var img=createHtmlElement({tag:"span",className:'downArrow',style:'background-color: #f2f2f2;margin: 2px;'});
            gridDivanni.appendChild(img);
            annLi.appendChild(gridDivanni);

            initialiseHideShowDashboard(gridDivanni);

            let visitableULanni =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                if(mainContent.doctorAnn.length>0)
                {
                    let docLi =createHtmlElement({tag:"li",className:"headingLi"});
                        var label=createHtmlElement({tag:"label",innerText:'Doctor(s) : ',className:"visitabletypename"});
                        docLi.appendChild(label);
                        visitableULanni.appendChild(docLi);
                        let visitabledocUL =createHtmlElement({tag:"ul"});
                            for (const ii in mainContent.doctorAnn)
                            {
                                let doc=mainContent.doctorAnn[ii];
                                let docLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                    var label=createHtmlElement({tag:"label",className:"listheading listheadinglist",innerText:doc.visitable_name+' - '+ new Date(doc.anniversary).toLocaleDateString('en-IN',{month:'short',day:'2-digit',year:'numeric'})})
                                    docLi.appendChild(label);
                                visitabledocUL.appendChild(docLi);
                            }
                        docLi.appendChild(visitabledocUL);
                        annLi.appendChild(visitableULanni);
                }
                if(mainContent.cipAnn.length>0)
                {
                    let docLi =createHtmlElement({tag:"li",className:"headingLi"});
                        var label=createHtmlElement({tag:"label",innerText:'Cip(s) : ',className:"visitabletypename"});
                        docLi.appendChild(label);
                        visitableULanni.appendChild(docLi);
                        let visitabledocUL =createHtmlElement({tag:"ul"});
                            for (const ii in mainContent.cipAnn)
                            {
                                let cip=mainContent.cipAnn[ii];
                                let docLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                    var label=createHtmlElement({tag:"label",className:"VisibleName",innerText:cip.visitable_name+' - '+ new Date(cip.anniversary).toLocaleDateString('en-IN',{month:'short',day:'2-digit',year:'numeric'})});
                                    docLi.appendChild(label);
                                visitabledocUL.appendChild(docLi);
                            }
                        docLi.appendChild(visitabledocUL);
                        annLi.appendChild(visitableULanni);
                }
                if(mainContent.cipAnn.length==0 && mainContent.doctorAnn.length==0)
                {

                    let visitableULplan =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                        let workLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                        var label=createHtmlElement({tag:"label",innerText:"No Anniversray For This Week",className:"VisibleName",style:'text-transform: capitalize;margin: 2em auto;'});

                        workLi.appendChild(label);
                        visitableULplan.appendChild(workLi);
                        annLi.appendChild(visitableULplan);
                }

            outerULanni.appendChild(annLi);
            right_section.appendChild(outerULanni);


            //plan
            let outerULplan =createHtmlElement({tag:"ul"});
                let planLi =createHtmlElement({tag:"li",className:"planLi list breadcrumbs",style:'color:#f2f2f2'});
                	let gridDivplan =createHtmlElement({tag:"div",className:"grid"});
               			var firstdiv=createHtmlElement({tag:"div",});
                			var label=createHtmlElement({tag:"label",innerText:'Plan ( '+ mainContent.date +' )'});
                		firstdiv.appendChild(label);
                	gridDivplan.appendChild(firstdiv);
                		var img=createHtmlElement({tag:"span",className:'downArrow',style:'background-color: #f2f2f2;margin: 2px;'});
                	gridDivplan.appendChild(img);
                planLi.appendChild(gridDivplan);

                initialiseHideShowDashboard(gridDivplan);
                if(mainContent.planDashboard.length>0){
                    for (const key in mainContent.planDashboard) {
                        if (Object.hasOwnProperty.call(mainContent.planDashboard, key)) {
                            const element = mainContent.planDashboard[key];
                            let visitableULplan =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});

                                let workLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                var label=createHtmlElement({tag:"label",innerText:"Work Type : "+ element.field,className:"VisibleName",style:'text-transform: capitalize;'});
                                workLi.appendChild(label);
                                visitableULplan.appendChild(workLi);

                                let durationLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                var label=createHtmlElement({tag:"label",innerText:"Duration : "+element.duration,className:"VisibleName",style:'text-transform: capitalize;'});
                                durationLi.appendChild(label);
                                visitableULplan.appendChild(durationLi);

                                for (const key in element.locplan) {
                                    if (Object.hasOwnProperty.call(element.locplan, key)) {
                                        const element12 = element.locplan[key];
                                        if(element12.transit!=undefined)
                                        {
                                            let fromLocationLi=createHtmlElement({tag:"li",className:"listheadinglist"});
                                            var label=createHtmlElement({tag:"label",innerText:element12.transit+" Location : "+ element12.location_id , className : "VisibleName" ,style:'text-transform: capitalize;'});
                                            fromLocationLi.appendChild(label);
                                            visitableULplan.appendChild(fromLocationLi);
                                        }
                                        else if(element12.visitables.length!=0 )
                                        {

                                            let LocationLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                            var label=createHtmlElement({tag:"label",innerText:"Location : ",className:"VisibleName",style:'text-transform: capitalize;'});
                                            LocationLi.appendChild(label);
                                            visitableULplan.appendChild(LocationLi);


                                            let outerULplanLocation =createHtmlElement({tag:"ul",style:'padding-bottom:3px;'});
                                                let planLocationLi =createHtmlElement({tag:"li",className:"locationLi list"});
                                                    let gridDivplanLocation =createHtmlElement({tag:"div",className:"grid"});
                                                        var firstdiv=createHtmlElement({tag:"div",});
                                                            var label=createHtmlElement({tag:"label",innerText:element12.location_id, className : "listheadingtag" ,style:'text-transform: capitalize;'});
                                                        firstdiv.appendChild(label);
                                                    gridDivplanLocation.appendChild(firstdiv);
                                                        var img=createHtmlElement({tag:"span",className:'downArrow'});
                                                    gridDivplanLocation.appendChild(img);
                                                planLocationLi.appendChild(gridDivplanLocation );

                                                initialiseHideShowDashboardPlanLocation(gridDivplanLocation);
                                                let outerULplanLocationDataUl =createHtmlElement({tag:"ul"});



                                            //var span = createHtmlElement({tag:"span",innerText:element12.location_id,className:' listheading listheadinglist'});
                                            //right_section.appendChild(span);

                                            // if(element12.visitables.length!=0){
                                                var docs=[];
                                                var cips=[];
                                                var chemists=[];
                                                for (const key in element12.visitables) {
                                                    if (Object.hasOwnProperty.call(element12.visitables, key)) {
                                                        const element13 = element12.visitables[key];
                                                        var table=element13.class;
                                                        if(table.indexOf('Chemist')!=-1){
                                                                chemists.push(element13.id);
                                                        }
                                                        if(table.indexOf('Cip')!=-1){
                                                            cips.push(element13.id);
                                                        }
                                                        if(table.indexOf('Doctor')!=-1){
                                                            docs.push(element13.id);
                                                        }

                                                    }
                                                }

                                                if(cips.length>0)
                                                {
                                                const cip = Object.assign({}, cips);
                                                    let cipLi =createHtmlElement({tag:"li",className:"headingLi"});
                                                    var label=createHtmlElement({tag:"label",innerText:'Cip(s) : ',className:"listheadingtag"});
                                                    cipLi .appendChild(label);
                                                    outerULplanLocationDataUl .appendChild(cipLi );
                                                    let visitableUL =createHtmlElement({tag:"ul"});
                                                        for (const ii in cip)
                                                        {
                                                            let nameLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                                                var label=createHtmlElement({tag:"label",className:"VisibleName",innerText:cip[ii]});
                                                                nameLi .appendChild(label);
                                                            visitableUL.appendChild(nameLi );
                                                        }
                                                    cipLi .appendChild(visitableUL);
                                                    outerULplanLocationDataUl .appendChild(cipLi );
                                                    planLocationLi.appendChild(outerULplanLocationDataUl );
                                                }
                                                if(docs.length>0){
                                                const doc= Object.assign({}, docs);
                                                    let cipLi =createHtmlElement({tag:"li",className:"headingLi"});
                                                    var label=createHtmlElement({tag:"label",innerText:'Doctor(s) : ',className:"listheadingtag"});
                                                    cipLi .appendChild(label);
                                                    outerULplanLocationDataUl .appendChild(cipLi );
                                                    let visitableUL =createHtmlElement({tag:"ul"});
                                                        for (const ii in doc)
                                                        {
                                                            let nameLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                                                var label=createHtmlElement({tag:"label",className:"VisibleName",innerText:doc[ii]});
                                                                nameLi .appendChild(label);
                                                            visitableUL.appendChild(nameLi );
                                                        }
                                                    cipLi .appendChild(visitableUL);
                                                    outerULplanLocationDataUl .appendChild(cipLi );
                                                    planLocationLi.appendChild(outerULplanLocationDataUl );
                                                }
                                                if(chemists.length>0){
                                                const chemist= Object.assign({}, chemists);
                                                    let cipLi =createHtmlElement({tag:"li",className:"headingLi"});
                                                        var label=createHtmlElement({tag:"label",innerText:'Chemist(s) : ',className:"listheadingtag"});
                                                        cipLi .appendChild(label);
                                                        outerULplanLocationDataUl .appendChild(cipLi );
                                                        let visitableUL =createHtmlElement({tag:"ul"});
                                                            for (const ii in chemist)
                                                            {
                                                                let nameLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                                                                    var label=createHtmlElement({tag:"label",className:"VisibleName",innerText:chemist[ii]});
                                                                    nameLi .appendChild(label);
                                                                visitableUL.appendChild(nameLi );
                                                            }
                                                        cipLi .appendChild(visitableUL);
                                                        outerULplanLocationDataUl .appendChild(cipLi );
                                                        planLocationLi.appendChild(outerULplanLocationDataUl );
                                                }
                                            // }
                                            outerULplanLocation .appendChild(planLocationLi);
                                            visitableULplan.appendChild(outerULplanLocation );
                                        }
                                        else{

                                            let fromLocationLi=createHtmlElement({tag:"li",className:"listheadinglist"});
                                            var label=createHtmlElement({tag:"label",innerText:" Location : "+ element12.location_id , className : "VisibleName" ,style:'text-transform: capitalize;'});
                                            fromLocationLi.appendChild(label);
                                            visitableULplan.appendChild(fromLocationLi);
                                            }

                                    }
                                }

                            planLi.appendChild(visitableULplan);
                        }
                    }
                }
                else{

                    let visitableULplan =createHtmlElement({tag:"ul",style:"background-color:#e6e0e0;"});
                        let workLi =createHtmlElement({tag:"li",className:"listheadinglist"});
                        var label=createHtmlElement({tag:"label",innerText:"No Plan For Today",className:"VisibleName",style:'text-transform: capitalize;margin: 2em auto;'});

                        workLi.appendChild(label);
                        visitableULplan.appendChild(workLi);
                        planLi.appendChild(visitableULplan);
                }

            outerULplan.appendChild(planLi);
            right_section.appendChild(outerULplan);

        maindiv.appendChild(right_section);

    document.querySelector("#mainSection").appendChild(maindiv);


}
function showChangePasswordFormData(mainContent)
{
    var form = createHtmlElement({tag:"form",id:"changePasswordForm",className:'formDiv'});
    form.appendChild(createFieldSet({tag:"input",value:'',id:"old_password",name:"old_password",type:"password",innerText:"Old Password"}));
    form.appendChild(createFieldSet({tag:"input",value:'',id:"new_password",name:"new_password",type:"password",innerText:"New Password"}));
    form.appendChild(createFieldSet({tag:"input",value:'',id:"confirm_password",name:"confirm_password",type:"password",innerText:"Confirm Password"}));

    var input =createHtmlElement({tag:"button",type:'button',className:'PopUpButton',innerText:'Update',});
    input.dataset.url=mainContent.url;
    input.dataset.csrf = mainContent.csrf;
    form.appendChild(input);



    var div =createHtmlElement({tag:"div",id:'PopUpForm'});

    var header = createHtmlElement({tag:"header",id:"FormHeader",className:"grid"});
    var img =createHtmlElement({tag:"img",src:'image/close.svg',id:'PopUpClose'});
    var header1=createHtmlElement({tag:"h3",innerText:'Change Password'});
    header.appendChild(header1);
    header.appendChild(img);
    div.appendChild(header);

    div.appendChild(form);
    document.getElementsByTagName("body")[0].appendChild(div);
}

initialiseHideShowDashboard=(element)=>{
    element.addEventListener('click',function(evt){
        button_area = evt.currentTarget.parentNode;
        if(button_area.classList.contains('show')){
            button_area.classList.remove('show');
        }else{
             button_area.classList.add('show');
        }
    });
}
initialiseHideShowDashboardPlanLocation=(element)=>{
// document.querySelectorAll(".locationLi").forEach(element => {
        element.addEventListener('click',function(evt){
            button_area = evt.currentTarget.parentNode;
            if(button_area.classList.contains('show')){
                button_area.classList.remove('show');
            }else{
                document.querySelectorAll(".locationLi.show").forEach(ele=>{
                    ele.classList.remove("show");
                });
                button_area.classList.add('show');
            }
        });
}
