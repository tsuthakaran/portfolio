const clearButton = document.getElementById("clearButton");

clearButton.addEventListener("click", function (event) {
  event.preventDefault();

  const confirmation = confirm("Are you sure you want to clear the contents of this post?");

  if (confirmation) {
    document.getElementById("blog_title").value = "";
    document.getElementById("blog_content").value = "";
  }
});

const postButton = document.getElementById("postButton");
postButton.addEventListener("click", function (event) {
  let title = document.getElementById('blog_title');
  let titleValue = title.value.trim();
  let content = document.getElementById('blog_content');
  let contentValue = content.value.trim();

  if (titleValue === '' || contentValue === '') {
      event.preventDefault();

      if (titleValue === '') {
          title.classList.add('emptyInput');
      } else {
          title.classList.remove('emptyInput');
      }

      if (contentValue === '') {
          content.classList.add('emptyInput');
      } else {
          content.classList.remove('emptyInput');
      }
  }
});


const previewButton = document.getElementById('previewButton');

previewButton.addEventListener('click', function() {
  let title = document.getElementById('blog_title').value.trim();
  let content = document.getElementById('blog_content').value.trim();

  if (title === '' || content === '') {
    event.preventDefault();

    if (title === '') {
        document.getElementById('blog_title').classList.add('emptyInput');
    } else {
        document.getElementById('blog_title').classList.remove('emptyInput');
    }

    if (content === '') {
        document.getElementById('blog_content').classList.add('emptyInput');
    } else {
        document.getElementById('blog_content').classList.remove('emptyInput');
    }
  } else {
    const previewDiv = document.createElement('div');
    previewDiv.id = 'preview';
    previewDiv.className = 'blog_post';

    const previewTitle = document.createElement('h4'); 
    previewTitle.textContent = title;
    previewDiv.appendChild(previewTitle);

    const previewParagraph = document.createElement('p');
    previewParagraph.textContent = content;
    previewDiv.appendChild(previewParagraph);

    const previewContent = document.getElementById('preview_content');
    previewContent.appendChild(previewDiv);

    const closeButton = document.createElement('button');
    closeButton.id = 'closePreview';
    closeButton.textContent = 'Close Preview';
    closeButton.addEventListener('click', function() {
      previewDiv.remove();
      closeButton.remove();
    });
  
    const previewButton = document.getElementById('preview_button');
    previewButton.appendChild(closeButton);
  }
});

