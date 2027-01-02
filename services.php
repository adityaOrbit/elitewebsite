<?php
$page = [
    'title'               => 'Services - Maintenance, Upgrades & Repairs | Elite Furnaces',
    'description'         => 'Elite provides expert furnace service, maintenance, repairs, calibration, and operator training backed by 40 years’ experience and 100% customer satisfaction.',
    'keywords'            => 'furnaces, elite thermal, elite UK, elite thermal systems uk, tube furnaces, tube furnace, industrial furnaces, laboratory furnaces, muffle furnaces, kilns, laboratory ovens, thermal analysers, coal and coke, elite, furnaces uk, furnace repairs, furnaces accessories',
    'image'               => 'https://elitefurnaces.com/assets/images/services.webp',
    'og_description'      => 'Extend the lifespan and enhance the productivity of your furnace or oven with preventive maintenance from our skilled engineers and high-quality spare parts sourced directly from our factory.',
    'twitter_description' => 'Extend the lifespan and enhance the productivity of your furnace or oven with preventive maintenance from our skilled engineers and high-quality spare parts sourced directly from our factory.',
];
ob_start(); ?>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://elitefurnaces.com/"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Services",
            "item": "https://elitefurnaces.com/services"
        }
    ]
}</script>
<script type="application/ld+json">{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Services",
    "url": "https://elitefurnaces.com/services",
    "description": "Explore installation, maintenance, calibration, repair and technical support services for laboratory and industrial furnaces.",
    "mainEntity": {
        "@type": "Organization",
        "name": "Elite Thermal Systems Ltd",
        "url": "https://elitefurnaces.com",
        "logo": "https://elitefurnaces.com/assets/images/logo/elitelogo.png"
    }
}</script>
<link rel="stylesheet" href="assets/css/home.css"><link rel="stylesheet" href="assets/css/about-contact.css"><link rel="stylesheet" href="assets/css/inner-pages.css">
<?php
$page['head'] = ob_get_clean();
$img = 'assets/images/';
$services = [
    ['file-contract', 'Maintenance Contracts', 'We offer attractive Maintenance contracts for different tenures to ensure the successful functioning of the Equipment.'],
    ['thermometer-half', 'Calibration', 'We do Calibration checks on Thermocouples &amp; Instrumentation.'],
    ['certificate', 'Certification', 'Certificates can be supplied with results traceable to UK National Standards.'],
    ['tools', 'Refurbishment', 'We provide full refurbishment service covering Insulation, Electrics &amp; Instrumentation.'],
    ['arrow-circle-up', 'Equipment Upgrades', 'Please contact our team for attractive equipment upgrades.'],
    ['wrench', 'Repair and Replacement', 'We provide repair and replacements for Thermocouple and other parts.'],
    ['chalkboard-teacher', 'Operator Training', 'Operator training is a core area of service where total integrated service training is given to the end user by our highly experienced personnel.'],
    ['ambulance', 'Emergency Breakdown Visits', 'Breakdown visits are an integral part of our service support.'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="hm">

  <section class="hm-hero hm-hero--video hm-hero--page hm-hero--short in-person in-lap">
    <picture><img class="hm-video" src="<?= $img ?>service-banner.jpg" alt=""></picture>
    <?php hero_crumbs('Services'); ?>
    <div class="hm-wrap">
      <div class="hm-hero__text"><h1>Services</h1></div>
    </div>
  </section>

  <div class="hm-wrap hm-facts sv-facts">
    <ul>
      <li><i class="fas fa-industry" aria-hidden="true"></i><h3>40 Years Experience</h3></li>
      <li><i class="fas fa-smile" aria-hidden="true"></i><h3>100% Customer Satisfaction</h3></li>
      <li><i class="fas fa-clock" aria-hidden="true"></i><h3>Prompt &amp; Timely Service</h3></li>
    </ul>
  </div>

  <section class="hm-sec">
    <div class="hm-wrap">
      <div class="hm-head">
        <h2>Service, Maintenance, Upgrades &amp; Repairs</h2>
        <p>Elite personnel take pride in providing the highest possible standard of customer care, together with the delivery of a comprehensive range of services designed to ensure that your equipment operates safely and efficiently.</p>
      </div>
      <ul class="hm-why sv-grid">
<?php foreach ($services as [$icon, $name, $text]): ?>
        <li><i class="fas fa-<?= $icon ?>" aria-hidden="true"></i><div><h3><?= $name ?></h3><p><?= $text ?></p></div></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hm-sec hm-sec--grey">
    <div class="hm-wrap">
      <div class="ct-card crmWebToEntityForm" id="crmWebToEntityForm">
        <div class="ct-info sv-info">
          <div>
          <h2>Book Service Visit</h2>
          <ul>
            <li><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:+441858469834">+44 (0) 1858469834</a></li>
            <li><i class="fab fa-whatsapp" aria-hidden="true"></i><a href="https://wa.me/447955405347" target="_blank" rel="noopener">+44 (0)7955 405347</a></li>
            <li><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:contact@elitefurnaces.com">contact@elitefurnaces.com</a></li>
          </ul>
          </div>
          <div class="ct-office">
            <h3>UK Office</h3>
            <p>Units F1, F2 and F3 , Welland Business Park, Valley Way, Market Harborough. Leicestershire. LE16 7PS</p>
            <p>Hours: Mon-Fri: 8:30 am – 5:00 pm</p>
          </div>
        </div>
        <form id="webform533235000010422001" class="ct-form" action="https://crm.zoho.in/crm/WebToLeadForm" name="WebToLeads533235000010422001" method="POST" onsubmit="document.charset='UTF-8'; return checkMandatory533235000010422001()" accept-charset="UTF-8">
          <!-- Zoho form "Book Service Visit". Do not change field names, ids or hidden values. -->
          <input type="hidden" name="xnQsjsdp" value="07fcc3319ac410f232c6949e2b5def350f2d9817c8b5349bf2a8092c63515c96">
          <input type="hidden" name="zc_gad" id="zc_gad" value="">
          <input type="hidden" name="xmIwtLD" value="1c94e309c4583defd87c7e3fe6e857ca2029535a1bd364d3c7580602190665593b63da975adc261d03185d432a0890e6">
          <input type="hidden" name="actionType" value="TGVhZHM=">
          <input type="hidden" name="returnURL" value="https://elitefurnaces.com/thankyou">
          <input type="text" name="aG9uZXlwb3Q" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div hidden><select id="Lead_Source" name="Lead Source" aria-label="Lead Source"><option value="-None-">-None-</option><option value="Advertisement">Advertisement</option><option value="Analytica 2024">Analytica 2024</option><option value="Analytica Lab Africa 8th to 10th July, 2025">Analytica Lab Africa 8th to 10th July, 2025</option><option value="ArabLab 2023">ArabLab 2023</option><option value="Chat">Chat</option><option value="Cold Call">Cold Call</option><option value="Contact Us">Contact Us</option><option value="Dealer / Distributor">Dealer &#x2f; Distributor</option><option value="Email">Email</option><option value="Employee Referral">Employee Referral</option><option value="External Referral">External Referral</option><option value="Facebook">Facebook</option><option value="Internal Seminar">Internal Seminar</option><option value="Online Store">Online Store</option><option value="Partner">Partner</option><option value="Public Relations">Public Relations</option><option value="Service Visit" selected>Service Visit</option><option value="Trade Show">Trade Show</option><option value="Twitter">Twitter</option><option value="Web Download">Web Download</option><option value="Web Research">Web Research</option></select></div>
          <p class="ct-field"><label for="Last_Name">Name <span aria-hidden="true">*</span></label><input type="text" id="Last_Name" name="Last Name" maxlength="80" required autocomplete="name"></p>
          <p class="ct-field"><label for="Company">Company <span aria-hidden="true">*</span></label><input type="text" id="Company" name="Company" maxlength="200" required autocomplete="organization"></p>
          <p class="ct-field"><label for="LEADCF5">Select Service <span aria-hidden="true">*</span></label><select id="LEADCF5" name="LEADCF5" required><option value="-None-">-None-</option><option value="Maintenance Contracts" selected>Maintenance Contracts</option><option value="Refurbishment">Refurbishment</option><option value="Calibration">Calibration</option><option value="Operator Training">Operator Training</option><option value="Equipment Upgrades">Equipment Upgrades</option><option value="Certification">Certification</option><option value="Emergency Breakdown Visit">Emergency Breakdown Visit</option></select></p>
          <p class="ct-field"><label for="LEADCF1">Country Name <span aria-hidden="true">*</span></label><select id="LEADCF1" name="LEADCF1" required><option value="-None-">-None-</option><option value="Afghanistan">Afghanistan</option><option value="Albania">Albania</option><option value="Algeria">Algeria</option><option value="American Samoa">American Samoa</option><option value="Andorra">Andorra</option><option value="Angola">Angola</option><option value="Anguilla">Anguilla</option><option value="Antarctica">Antarctica</option><option value="Antigua and Barbuda">Antigua and Barbuda</option><option value="Argentina">Argentina</option><option value="Armenia">Armenia</option><option value="Aruban">Aruban</option><option value="Australia">Australia</option><option value="Austria">Austria</option><option value="Azerbaijan">Azerbaijan</option><option value="Bahamas">Bahamas</option><option value="Bahrain">Bahrain</option><option value="Bangladesh">Bangladesh</option><option value="Barbados">Barbados</option><option value="Belarus">Belarus</option><option value="Belgium">Belgium</option><option value="Belize">Belize</option><option value="Benin">Benin</option><option value="Bermuda">Bermuda</option><option value="Bhutan">Bhutan</option><option value="Bolivia">Bolivia</option><option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option><option value="Botswana">Botswana</option><option value="Bouvet Island">Bouvet Island</option><option value="Brazil">Brazil</option><option value="British Indian Ocean Territory">British Indian Ocean Territory</option><option value="British Virgin Islands">British Virgin Islands</option><option value="Brunei">Brunei</option><option value="Bulgaria">Bulgaria</option><option value="Burkina Faso">Burkina Faso</option><option value="Burundi">Burundi</option><option value="Cambodia">Cambodia</option><option value="Cameroon">Cameroon</option><option value="Canada">Canada</option><option value="Cape Verde">Cape Verde</option><option value="Cayman Islands">Cayman Islands</option><option value="Central African Republic">Central African Republic</option><option value="Chad">Chad</option><option value="Chile">Chile</option><option value="China">China</option><option value="Christmas Island">Christmas Island</option><option value="Cocos Islands">Cocos Islands</option><option value="Colombia">Colombia</option><option value="Comoros">Comoros</option><option value="Republic of the Congo">Republic of the Congo</option><option value="Cook Islands">Cook Islands</option><option value="Costa Rica">Costa Rica</option><option value="Croatia">Croatia</option><option value="Cuba">Cuba</option><option value="Cyprus">Cyprus</option><option value="Czech Republic">Czech Republic</option><option value="Cote d&#x27;Ivoire">Cote d&#x27;Ivoire</option><option value="Denmark">Denmark</option><option value="Djibouti">Djibouti</option><option value="Dominica">Dominica</option><option value="Dominican Republic">Dominican Republic</option><option value="Ecuador">Ecuador</option><option value="Egypt">Egypt</option><option value="El Salvador">El Salvador</option><option value="Equatorial Guinea">Equatorial Guinea</option><option value="Eritrea">Eritrea</option><option value="Estonia">Estonia</option><option value="Ethiopia">Ethiopia</option><option value="Falkland Islands">Falkland Islands</option><option value="Faroe Islands">Faroe Islands</option><option value="Fiji">Fiji</option><option value="Finland">Finland</option><option value="France">France</option><option value="French Guiana">French Guiana</option><option value="French Polynesia">French Polynesia</option><option value="French Southern Territories">French Southern Territories</option><option value="Gabon">Gabon</option><option value="Gambia">Gambia</option><option value="Georgia">Georgia</option><option value="Germany">Germany</option><option value="Ghana">Ghana</option><option value="Gibraltar">Gibraltar</option><option value="Greece">Greece</option><option value="Greenland">Greenland</option><option value="Grenada">Grenada</option><option value="Guadeloupe">Guadeloupe</option><option value="Guam">Guam</option><option value="Guatemala">Guatemala</option><option value="Guernsey">Guernsey</option><option value="Guinea">Guinea</option><option value="GuineaBissau">GuineaBissau</option><option value="Guyana">Guyana</option><option value="Haiti">Haiti</option><option value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option><option value="Honduras">Honduras</option><option value="Hong Kong">Hong Kong</option><option value="Hungary">Hungary</option><option value="Iceland">Iceland</option><option value="India">India</option><option value="Indonesia">Indonesia</option><option value="Iran">Iran</option><option value="Iraq">Iraq</option><option value="Ireland">Ireland</option><option value="Israel">Israel</option><option value="Italy">Italy</option><option value="Jamaica">Jamaica</option><option value="Japan">Japan</option><option value="Jersey">Jersey</option><option value="Jordan">Jordan</option><option value="Kazakhstan">Kazakhstan</option><option value="Kenya">Kenya</option><option value="Kiribati">Kiribati</option><option value="Kosovo">Kosovo</option><option value="Kuwait">Kuwait</option><option value="Kyrgyzstan">Kyrgyzstan</option><option value="Laos">Laos</option><option value="Latvia">Latvia</option><option value="Lebanon">Lebanon</option><option value="Lesotho">Lesotho</option><option value="Liberia">Liberia</option><option value="Libya">Libya</option><option value="Liechtenstein">Liechtenstein</option><option value="Lithuania">Lithuania</option><option value="Luxembourg">Luxembourg</option><option value="Macao">Macao</option><option value="North Macedonia">North Macedonia</option><option value="Madagascar">Madagascar</option><option value="Malawi">Malawi</option><option value="Malaysia">Malaysia</option><option value="Maldives">Maldives</option><option value="Mali">Mali</option><option value="Malta">Malta</option><option value="Marshall Islands">Marshall Islands</option><option value="Martinique">Martinique</option><option value="Mauritania">Mauritania</option><option value="Mauritius">Mauritius</option><option value="Mayotte">Mayotte</option><option value="Mexico">Mexico</option><option value="Micronesia">Micronesia</option><option value="Moldova">Moldova</option><option value="Monaco">Monaco</option><option value="Mongolia">Mongolia</option><option value="Montenegro">Montenegro</option><option value="Montserrat">Montserrat</option><option value="Morocco">Morocco</option><option value="Mozambique">Mozambique</option><option value="Myanmar">Myanmar</option><option value="Namibia">Namibia</option><option value="Nauru">Nauru</option><option value="Nepal">Nepal</option><option value="Netherlands">Netherlands</option><option value="Netherlands Antilles">Netherlands Antilles</option><option value="New Caledonia">New Caledonia</option><option value="New Zealand">New Zealand</option><option value="Nicaragua">Nicaragua</option><option value="Niger">Niger</option><option value="Nigeria">Nigeria</option><option value="Niue">Niue</option><option value="Norfolk Island">Norfolk Island</option><option value="North Korea">North Korea</option><option value="Northern Ireland">Northern Ireland</option><option value="Northern Mariana Islands">Northern Mariana Islands</option><option value="Norway">Norway</option><option value="Oman">Oman</option><option value="Pakistan">Pakistan</option><option value="Palau">Palau</option><option value="Palestine">Palestine</option><option value="Panama">Panama</option><option value="Papua New Guinea">Papua New Guinea</option><option value="Paraguay">Paraguay</option><option value="Peru">Peru</option><option value="Philippines">Philippines</option><option value="Pitcairn">Pitcairn</option><option value="Poland">Poland</option><option value="Portugal">Portugal</option><option value="Puerto Rico">Puerto Rico</option><option value="Qatar">Qatar</option><option value="Reunion">Reunion</option><option value="Romania">Romania</option><option value="Russia">Russia</option><option value="Rwanda">Rwanda</option><option value="Saint Helena">Saint Helena</option><option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option><option value="Saint Lucia">Saint Lucia</option><option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option><option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option><option value="Samoa">Samoa</option><option value="San Marino">San Marino</option><option value="Sao Tome and Principe">Sao Tome and Principe</option><option value="Saudi Arabia">Saudi Arabia</option><option value="Senegal">Senegal</option><option value="Serbia">Serbia</option><option value="Serbia and Montenegro">Serbia and Montenegro</option><option value="Seychelles">Seychelles</option><option value="Sierra Leone">Sierra Leone</option><option value="Singapore">Singapore</option><option value="Slovakia">Slovakia</option><option value="Slovenia">Slovenia</option><option value="Solomon Islands">Solomon Islands</option><option value="Somalia">Somalia</option><option value="South Africa">South Africa</option><option value="South Georgia and the South Sandwich Islands">South Georgia and the South Sandwich Islands</option><option value="South Korea">South Korea</option><option value="Spain">Spain</option><option value="Sri Lanka">Sri Lanka</option><option value="Sudan">Sudan</option><option value="Suriname">Suriname</option><option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option><option value="Eswatini">Eswatini</option><option value="Sweden">Sweden</option><option value="Switzerland">Switzerland</option><option value="Syria">Syria</option><option value="Taiwan">Taiwan</option><option value="Tajikistan">Tajikistan</option><option value="Tanzania">Tanzania</option><option value="Thailand">Thailand</option><option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option><option value="Timor-Leste">Timor-Leste</option><option value="Togo">Togo</option><option value="Tokelau">Tokelau</option><option value="Tonga">Tonga</option><option value="Trinidad and Tobago">Trinidad and Tobago</option><option value="Tunisia">Tunisia</option><option value="Turkey">Turkey</option><option value="Turkmenistan">Turkmenistan</option><option value="Turks and Caicos Islands">Turks and Caicos Islands</option><option value="Tuvalu">Tuvalu</option><option value="Virgin Islands">Virgin Islands</option><option value="Uganda">Uganda</option><option value="Ukraine">Ukraine</option><option value="United Arab Emirates">United Arab Emirates</option><option value="United Kingdom">United Kingdom</option><option value="United States">United States</option><option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option><option value="Uruguay">Uruguay</option><option value="Uzbekistan">Uzbekistan</option><option value="Vanuatu">Vanuatu</option><option value="Vatican">Vatican</option><option value="Venezuela">Venezuela</option><option value="Vietnam">Vietnam</option><option value="Wallis and Futuna">Wallis and Futuna</option><option value="Western Sahara">Western Sahara</option><option value="Yemen">Yemen</option><option value="Zambia">Zambia</option><option value="Zimbabwe">Zimbabwe</option><option value="Aland Islands">Aland Islands</option></select></p>
          <p class="ct-field"><label for="Mobile">Mobile <span aria-hidden="true">*</span></label><input type="tel" id="Mobile" name="Mobile" maxlength="30" required autocomplete="tel"></p>
          <p class="ct-field"><label for="Email">Email <span aria-hidden="true">*</span></label><input type="email" id="Email" name="Email" maxlength="100" required ftype="email" autocomplete="email"></p>
          <p class="ct-field"><label for="Street">Street <span aria-hidden="true">*</span></label><input type="text" id="Street" name="Street" maxlength="250" required autocomplete="address-line1"></p>
          <p class="ct-field"><label for="City">City <span aria-hidden="true">*</span></label><input type="text" id="City" name="City" maxlength="100" required autocomplete="address-level2"></p>
          <p class="ct-field ct-field--full"><label for="Description">Description <span aria-hidden="true">*</span></label><textarea id="Description" name="Description" rows="4" required></textarea></p>
          <p class="ct-field"><label for="captchaField533235000010422001">Enter the Captcha</label><input type="text" id="captchaField533235000010422001" name="enterdigest" maxlength="10" autocomplete="off" required></p>
          <div class="ct-captcha"><img id="imgid533235000010422001" src="https://crm.zoho.in/crm/CaptchaServlet?formId=1c94e309c4583defd87c7e3fe6e857ca2029535a1bd364d3c7580602190665593b63da975adc261d03185d432a0890e6&amp;grpid=07fcc3319ac410f232c6949e2b5def350f2d9817c8b5349bf2a8092c63515c96" alt="Captcha"><button type="button" onclick="reloadImg533235000010422001()"><i class="fas fa-sync-alt" aria-hidden="true"></i> Reload</button></div>
          <p class="ct-agree">By submitting, you agree to our <a href="privacy-policy" target="_blank">Privacy Policy</a> and <a href="terms-of-use" target="_blank">Terms of Use</a>.</p>
          <div class="ct-send"><input type="submit" id="formsubmit" class="formsubmit hm-btn hm-btn--red" value="Submit"></div>
          <script>
/* Do not remove this code. */
	function reloadImg533235000010422001() {
		var captcha = document.getElementById('imgid533235000010422001');
		if(captcha.src.indexOf('&d') !== -1 ) {
			captcha.src = captcha.src.substring(0, captcha.src.indexOf('&d'))+'&d'+new Date().getTime();
		}else{
			captcha.src = captcha.src+'&d'+new Date().getTime();
		}
	}
	function historyBack533235000010422001(){
		document.querySelector('.crmWebToEntityForm .formsubmit').removeAttribute('disabled');
		reloadImg533235000010422001();
		window.removeEventListener('focus', historyBack533235000010422001);
	}
	function validateEmail533235000010422001()
	{
		var form = document.forms['WebToLeads533235000010422001'];
		var emailFld = form.querySelectorAll('[ftype=email]');
		var i;
		for (i = 0; i < emailFld.length; i++)
		{
			var emailVal = emailFld[i].value;
			if((emailVal.replace(/^\s+|\s+$/g, '')).length!=0 )
			{
				var atpos=emailVal.indexOf('@');
				var dotpos=emailVal.lastIndexOf('.');
				if (atpos<1 || dotpos<atpos+2 || dotpos+2>=emailVal.length)
				{
					alert('Please enter a valid email address. ');
					emailFld[i].focus();
					return false;
				}
			}
		}
		return true;
	}

	function checkMandatory533235000010422001() {
		var mndFileds = new Array('Company','Last Name','Email','Mobile','Street','City','Description','LEADCF1','LEADCF5');
		var fldLangVal = new Array('Company','Name','Email','Mobile','Street','City','Description','Country\x20Name','Select\x20Service');
		for(i=0;i<mndFileds.length;i++) {
		  var fieldObj=document.forms['WebToLeads533235000010422001'][mndFileds[i]];
		  if(fieldObj) {
			if (((fieldObj.value).replace(/^\s+|\s+$/g, '')).length==0) {
			 if(fieldObj.type =='file')
				{ 
				 alert('Please select a file to upload.'); 
				 fieldObj.focus(); 
				 return false;
				} 
			alert(fldLangVal[i] +' cannot be empty.'); 
   	   	  	  fieldObj.focus();
   	   	  	  return false;
			}  else if(fieldObj.nodeName=='SELECT') {
  	   	   	 if(fieldObj.options[fieldObj.selectedIndex].value=='-None-') {
				alert(fldLangVal[i] +' cannot be none.'); 
				fieldObj.focus();
				return false;
			   }
			} else if(fieldObj.type =='checkbox'){
 	 	 	 if(fieldObj.checked == false){
				alert('Please accept  '+fldLangVal[i]);
				fieldObj.focus();
				return false;
			   } 
			 } 
			 try {
			     if(fieldObj.name == 'Last Name') {
				name = fieldObj.value;
 	 	 	    }
			} catch (e) {}
		    }
		}
		if(!validateEmail533235000010422001()){return false;}
		
	var urlparams = new URLSearchParams( window.location.search);
	if(urlparams.has('service') && (urlparams.get('service')==='smarturl')){
		var webform = document.getElementById('webform533235000010422001');
		 var service =  urlparams.get('service'); 
		var smarturlfield = document.createElement('input');
		smarturlfield.setAttribute('type','hidden');
		smarturlfield.setAttribute('value',service);
		smarturlfield.setAttribute('name','service');
		webform.appendChild(smarturlfield); 
	}

		document.querySelector('.crmWebToEntityForm .formsubmit').setAttribute('disabled', true);
		window.addEventListener('focus', historyBack533235000010422001);
	}
          </script>
          <script id='wf_anal' src='https://crm.zohopublic.in/crm/WebFormAnalyticsServeServlet?rid=7ea9e229972589cd136aa58a0b8c02b48dec842a64cac233f99c6e09fd73cef67853f8c1c964754af3b2fbf46cb4573agid59181b64fbdf58a50a7e1c576061a6b67dd1bc790e04e8f51c27d116a776873dgid6c082744305b6afd22f1ed6dc064addefcca5f7fe4125a157b7c85f5d6ab82ccgidbf6c92a47ebccffe2dc2ded44ac757d676c824a2da0adeecdd20d2a0f0712e08&tw=eacf4970ae2120ee5745d400daf68078c41fb6924dfff6eafd194000465135ac&version=v2'></script>
        </form>
      </div>
    </div>
  </section>

  <section class="hm-close">
    <img src="<?= $img ?>home/building.webp" alt="" loading="lazy">
    <div class="hm-wrap">
      <h2>Tell us what you need to heat or test, the temperature and the size.</h2>
      <p>Elite Thermal will recommend a standard model or a custom build.</p>
      <div class="hm-actions">
        <a class="hm-btn hm-btn--red" href="contactus">Request a Free Consultation</a>
        <a class="hm-btn hm-btn--white" href="tel:+441858469834">Call us</a>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
