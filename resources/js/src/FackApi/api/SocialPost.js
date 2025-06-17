export const Posts = [
  {
    images: [
      new URL('../../assets/images/page-img/p1.jpg', import.meta.url).href
    ],
    image: new URL('../../assets/images/page-img/p1.jpg', import.meta.url).href,
    description: 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
    id: '1',
    likes: 120,
    time: new Date('January 19, 2020 11:30:25'),
    is_follow: true,
    is_liked: true,
    user: {
      profile: new URL('../../assets/images/page-img/g1.jpg', import.meta.url).href,
      name: 'Nik Jon'
    },
    comments: [
      {
        image: new URL('../../assets/images/user/user-04.jpg', import.meta.url).href,
        user: { name: 'Paul Molive', msg: 'Lorem ipsum dolor sit amet', time: '5 min' },
        is_commentLike: true
      },
      {
        image: new URL('../../assets/images/user/user-03.jpg', import.meta.url).href,
        user: { name: 'Paul Molive', msg: 'Lorem ipsum dolor sit amet', time: '5 min' },
        is_commentLike: true
      }
    ]
  }
]