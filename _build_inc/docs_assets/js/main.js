$().ready(() => {
	//alert('ready');
	/*$('.source-code').each((i,e) => {
		//const block = $(e);
		
	});*/
	//$('.source-code').click((e) => $(e.delegateTarget).toggleClass('open'));
	
	//hljs.highlightAll();
	$('[data-highlight]').each((i,e) => hljs.highlightElement(e));
	$(window).on('hashchange',URLHashChanged).trigger('hashchange');
	
	$('.main-sidebar .main-sidebar-main-header .tool').click(function($ev){
		$ev.preventDefault();
		const but = $($ev.delegateTarget);
		$('.main-sidebar').toggleClass(`${but.data('toggle')}-active`);
		but.toggleClass('active');
	});
	
	$('.main-menu .sub-toggler').click(function($ev){
		$ev.preventDefault();
		const but = $($ev.delegateTarget);
		const parent = but.parent().parent();
		//parent.find('> .main-menu').toggleClass('open');
		parent.toggleClass('sub-open');
	});
	
	$('.main-menu > li.has-sub > .perma').each(function(i,el){
		const observer = new IntersectionObserver( 
		  ([e]) => e.target.classList.toggle('stuck', e.intersectionRatio < 1),
		  { threshold: [1] }
		);
		observer.observe(el);
	});
	
	const searchInput = $('#search-input');
	searchInput.keyup(() => doSearch(searchInput.val()));
});

const searchTimeout = null;
var searchResults = [];
var currentSearch = '';
function doSearch(term)
{
	if(searchTimeout !== null) clearTimeout(searchTimeout);
	setTimeout(function() {
		currentSearch = term;
		searchResults = [];
		$('.main-menu .pkg-title').each(function(i,el){
			const it = $(el);
			//console.log(`checking: ${it.html()}`);
			if(it.html().includes(term))
				searchResults.push(it);
		});
		checkSearchResults();
	},100);
}

function checkSearchResults()
{
	if(currentSearch.trim() === '') $('.main-sidebar').removeClass('has-search');
	else $('.main-sidebar').addClass('has-search');
	
	const results = $('.main-menu.search');
	results.find('> li:not(.empty)').remove();
	if(searchResults.length)
	{
		$('.main-sidebar').addClass('has-search-results');
		for(const x in searchResults)
		{
			const li = $('<li></li>').append(searchResults[x].parent().clone());
			li.find('.sub-toggler').remove();
			const title = li.find('.pkg-title');
			const termStart = title.html().indexOf(currentSearch);
			const termEnd = termStart + currentSearch.length;
			const termed = `<span class="search-term">${title.html().substr(termStart,currentSearch.length)}</span>`;
			title.html(termStart ? title.html().substr(0,termStart) + termed + title.html().substr(termEnd) : termed + title.html().substr(termEnd));
			results.append(li);
		}
	}
	else $('.main-sidebar').removeClass('has-search-results');
}

function copyToClipboard(element) {
	console.log("COPY TO CLIPBOARD",element);
    var $temp = $("<input type='hidden' />");
    $("body").append($temp);
    $temp.val(typeof element === 'string' ? element : $(element).text()).select();
    document.execCommand("copy");
    $temp.remove();
}

function URLHashChanged($e)
{
	console.log("URL HASH CHANGED",$e);
	if($e.originalEvent === undefined) console.log("evento inicial");
	else
	{
		console.log($e.originalEvent.oldURL + " >> " + $e.originalEvent.newURL);
	}
}