// Support for high-density devices.
if (window.devicePixelRatio > 1) {
  $('body').addClass('retina');
}

var StoryModel = Backbone.Model.extend({
    defaults: {
      title: '',
      path: '/',
      tags: [],
      current: false
    },
    
    initialize: function(){}
});

var StoryCollection = Backbone.Collection.extend({
	model: StoryModel
});
var Stories = new StoryCollection();

// Populate story collection from JSON feed.
$.getJSON("/stories.json", function(data) {

  $.each(data, function(key, val) {
    Stories.add({
      title: val.title,
      path: val.path,
      tags: new Array(val.tags),
      current: window.location.href.indexOf(val.path) > -1
    });
  });
  var currentStory = Stories.where({current: true})[0];

  // On the front page, list all tags.
  if (currentStory == undefined) {
    var tags = ['prinsesser', 'reven', 'konger', 'Askeladden', 'bjørnen', 'kjerringer', 'troll', 'grisen'];

    $.each(tags, function(index, tag) {
      var html = '<div class="category">'+
                 '<h2>'+ tag +'</h2>'+
                 storiesByTag(tag,'') +
                 '</div>';
      $('#index').append(html);
    });
  }

  // On story pages, get related tags.
  else {
    $.each(currentStory.get('tags')[0], function(index, tag) {
      var html = '<div class="category">' + storiesByTag(tag,'om ') + '</div>';
      $('#related > span').append(html);

      // Create verbose teaser text for tags.
      if (index == 0) {
        $('#tags').append('et eventyr om <span>' +tag+ '</span>');
        $('#ribbon > span').append(' om <span>' +tag+ '</span>');
      } else if (index != 0 && index < (currentStory.get('tags')[0].length-1)  ){
        $('#tags').append(', <span>' +tag+ '</span>');        
        $('#ribbon > span').append(', <span>' +tag+ '</span>');        
      } else {
        $('#tags').append(' og <span>' +tag+ '</span>');        
        $('#ribbon > span').append(' og <span>' +tag+ '</span>');        
      }

    });  
  }
}).error(function(jqXHR, textStatus, errorThrown) { // Debug the error!!
  alert.log("error " + textStatus);
  alert.log("error throw " + errorThrown);
  alert.log("incoming Text " + jqXHR.responseText);
});

$('#ribbon').bind('click', function() {
  var el = $('#related');
  if (el.height() == 0) {
    el.css({'height':'auto'});
    el.css({'height':el.height()});
  } else {
    el.removeAttr('style');
  }
});


// Return a linksoup with a title.
function storiesByTag(searchTag, title) {

  var similarStories = Stories.filter(function(model){
    var located = false;
    $.each(model.get('tags'), function(index, tag) {  
      if (tag.indexOf(searchTag) > -1) {
        located = true
      }
    });
    return located;
  });
  
  var markup = '';
  $.each(similarStories, function(index, story) {
    markup += '<a href="'+ story.get('path') +'">'+ story.get('title') +'</a>';
  });

  return markup;
}
