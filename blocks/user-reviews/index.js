( function ( blocks, element ) {

    var el = element.createElement;

    blocks.registerBlockType( 'user-reviews/block', {

        title: 'User Reviews Block',

        icon: 'star-filled',

        category: 'widgets',

        edit: function() {
            return el(
                'p',
                {},
                'User Reviews Block'
            );
        },

        save: function() {
            return null;
        }

    });

} )(
    window.wp.blocks,
    window.wp.element
);