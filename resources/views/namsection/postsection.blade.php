<section class="posts">
    <div class="container">
      <ul class="posts__list basic-flex">
        <li class="posts__item">
          @foreach ($posts as $post)
          <a href="#">
            <img src="/namangan/img/top1.png" alt="Image" class="posts__img">
            <h2 class="posts__title">{{ $post['title_'].session("lang") }}</h2>
            <span class="posts__date">{{ $post->created_at }} / {{ $post->updated_at }}</span>
            @endforeach
          </a>
        </li>
      </ul>
    </div>
  </section>

  <div class="container">
    <div class="notification basic-flex">
      <div class="notification__text basic-flex">
        <h3>Хотите узнать новости первыми? подключите уведомления!
        </h3>
      </div>
      <button type="button" class="notification__button btn">
        Включит  уведомления!
      </button>
    </div>
  </div>