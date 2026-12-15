<?php
/**
 * Instant, zero-API, human-like Course Selling, Student Support & Lead Capture Engine.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SSA_Engine {

    private $excluded_slugs = array(
        'dashboard', 'checkout', 'cart', 'my-account',
        'student-registration', 'instructor-registration', 'lost-password',
    );

    private $stop_words = array(
        'a', 'an', 'the', 'and', 'or', 'but', 'if', 'then', 'else', 'when',
        'at', 'by', 'for', 'with', 'about', 'against', 'between', 'into',
        'through', 'during', 'before', 'after', 'above', 'below', 'to', 'from',
        'up', 'down', 'in', 'out', 'on', 'off', 'over', 'under', 'again',
        'further', 'once', 'here', 'there', 'all', 'any', 'both', 'each',
        'few', 'more', 'most', 'other', 'some', 'such', 'no', 'nor', 'not',
        'only', 'own', 'same', 'so', 'than', 'too', 'very', 'can', 'will',
        'just', 'should', 'now', 'i', 'me', 'my', 'we', 'our', 'you', 'your',
        'he', 'she', 'it', 'they', 'them', 'what', 'which', 'who', 'whom',
        'this', 'that', 'these', 'those', 'am', 'is', 'are', 'was', 'were',
        'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did',
        'would', 'could', 'tell', 'please', 'hi', 'hello', 'hey', 'want',
        'need', 'know', 'get', 'find', 'give', 'much', 'many', 'how', 'where',
        'why', 'site', 'website', 'page', 'im', 'name', 'hai', 'hain', 'ka',
        'ki', 'ke', 'ko', 'me', 'mein', 'se', 'kya', 'kaise', 'kare',
    );

    public function answer( $message, $action = '', $context = array() ) {
        $options = ssa_get_options();
        $message = trim( (string) $message );
        $lower   = strtolower( $message );
        $visitor = array(
            'name'             => isset( $context['name'] ) ? sanitize_text_field( $context['name'] ) : '',
            'email'            => isset( $context['email'] ) ? sanitize_email( $context['email'] ) : '',
            'phone'            => isset( $context['phone'] ) ? sanitize_text_field( $context['phone'] ) : '',
            'interestedCourse' => isset( $context['interestedCourse'] ) ? sanitize_text_field( $context['interestedCourse'] ) : '',
            'awaiting'         => isset( $context['awaiting'] ) ? sanitize_key( $context['awaiting'] ) : '',
            'lastQuestion'     => isset( $context['lastQuestion'] ) ? sanitize_text_field( $context['lastQuestion'] ) : '',
        );
        $first_name = $this->first_name( $visitor['name'] );

        // 0. Handle inline lead form submission.
        if ( 'submit_lead' === $action ) {
            $this->save_lead( $visitor );
            $thanks_name = $first_name ? "Thank you, **{$first_name}**!" : 'Thank you!';
            $course_note = $visitor['interestedCourse'] ? " regarding **{$visitor['interestedCourse']}**" : '';
            return array(
                'reply'   => "{$thanks_name} I've recorded your details{$course_note}. Our admissions team will reach out to you shortly!",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        // 1. Detect conversational Name / Email / Phone input.
        $lead_reply = $this->handle_conversational_lead_capture( $message, $visitor );
        if ( null !== $lead_reply ) {
            return $lead_reply;
        }

        // 2. Empty message.
        if ( '' === $message ) {
            return array(
                'reply'   => 'Please type a question or pick one of the quick options below!',
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        // 3. Greetings.
        if ( $this->is_greeting( $lower ) ) {
            $greet = $first_name ? "Hi **{$first_name}**! " : 'Hi there! ';
            return array(
                'reply'   => $greet . "I can help you choose the right Phlebotomy course, check fees & duration, or help with student login & certificates. What are you looking for today?",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        // 4. Thanks / Goodbye.
        if ( $this->is_thanks( $lower ) ) {
            $n = $first_name ? ", **{$first_name}**" : '';
            return array(
                'reply'   => "You're very welcome{$n}! Let me know if you'd like to book a course or need anything else.",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        if ( $this->is_goodbye( $lower ) ) {
            $n = $first_name ? ", **{$first_name}**" : '';
            return array(
                'reply'   => "Goodbye{$n}! Have a great day ahead.",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        $visitor['lastQuestion'] = $message;

        // 5. Lead / Quote / Callback / Contact Intent.
        if ( $this->is_contact_intent( $lower ) ) {
            $lead_card = empty( $visitor['email'] ) && empty( $visitor['phone'] );
            return array(
                'reply'    => "I'd be happy to help you get started! Share your **name, email, phone, and course interest** below so our team can send you full details and available dates:",
                'leadCard' => $lead_card ? $this->build_lead_card( $visitor ) : null,
                'visitor'  => $visitor,
                'sources'  => array(),
            );
        }

        // 6. Student Support & Purchase / Enrollment History.
        if ( $this->is_student_support_intent( $lower ) ) {
            $login_url = home_url( '/student-login/' );

            if ( is_user_logged_in() ) {
                $user     = wp_get_current_user();
                $enrolled = get_user_meta( $user->ID, '_mlms_enrolled_courses', true );
                $certs    = get_user_meta( $user->ID, '_mlms_certificates', true );
                $courses  = $this->get_mc_courses();
                $el_list  = $this->get_elearning_courses();
                $by_id    = array();
                foreach ( $courses as $c ) {
                    $by_id[ $c['id'] ] = $c;
                }
                foreach ( $el_list as $el ) {
                    $by_id[ $el['id'] ] = array(
                        'id'          => $el['id'],
                        'title'       => $el['title'],
                        'short_title' => $el['title'],
                        'price'       => $el['price'],
                        'paypal_url'  => $el['pay_url'],
                        'url'         => $el['url'],
                    );
                }

                if ( is_array( $enrolled ) && ! empty( $enrolled ) ) {
                    $history_lines = array();
                    $unpurchased   = array();
                    foreach ( $enrolled as $cid ) {
                        if ( ! isset( $by_id[ $cid ] ) ) {
                            continue;
                        }
                        $c    = $by_id[ $cid ];
                        $name = $c['short_title'] ?: $c['title'];
                        $prog = function_exists( 'mc_lms_get_student_progress' ) ? mc_lms_get_student_progress( $user->ID, $cid ) : null;
                        $pct  = $prog ? $prog['percent'] . '% complete' : 'Enrolled';
                        $cert = ( is_array( $certs ) && ! empty( $certs[ $cid ] ) ) ? ' · Certificate: **' . $certs[ $cid ]['code'] . '**' : '';
                        $history_lines[] = "• **{$name}** ({$pct}{$cert})";
                    }
                    foreach ( $courses as $c ) {
                        if ( ! in_array( $c['id'], $enrolled, true ) ) {
                            $unpurchased[] = $c;
                        }
                    }

                    $rec_text = '';
                    $sources  = array( array( 'title' => 'Open My Learning Portal', 'url' => $login_url ) );
                    if ( ! empty( $unpurchased ) ) {
                        $next_c    = $unpurchased[0];
                        $next_name = $next_c['short_title'] ?: $next_c['title'];
                        $next_fee  = $next_c['price'] ? ' (£' . $next_c['price'] . ')' : '';
                        $rec_text  = "\n\n**Recommended Next Course for You:** **{$next_name}**{$next_fee} — a great next step to expand your clinical skills!";
                        $sources[] = array( 'title' => 'Enroll in ' . $next_name, 'url' => $next_c['paypal_url'] ?: $next_c['url'] );
                    }

                    return array(
                        'reply'   => "Hi **{$user->display_name}**! Here is your current course history:\n\n" . implode( "\n", $history_lines ) . $rec_text,
                        'visitor' => $visitor,
                        'sources' => $sources,
                    );
                }

                return array(
                    'reply'   => "Hi **{$user->display_name}**! You're signed in, and you don't have any enrolled courses yet. Open [Student Login & Learning Portal]({$login_url}) to start a free course, or tell me your background (Medical or Beginner) for a personalized recommendation!",
                    'visitor' => $visitor,
                    'sources' => array(
                        array( 'title' => 'Open Learning Portal', 'url' => $login_url ),
                    ),
                );
            }

            return array(
                'reply'   => "Here's how Student Support works:\n\n"
                           . "• **Student Login / Register:** Sign in at [Student Login]({$login_url}) using your registered email and password.\n"
                           . "• **Your Courses & Purchase History:** Once signed in, your enrolled courses and progress appear right on that page (and I can show your exact progress & personalized next-course recommendations right here too!).\n"
                           . "• **Download Certificate:** When you complete 100% of a course's chapters, click **Claim / Print Certificate** to save it as a PDF.",
                'visitor' => $visitor,
                'sources' => array(
                    array( 'title' => 'Student Login & Learning Portal', 'url' => $login_url ),
                ),
            );
        }

        // 7. Course Selling & Course Information (reads live mc_course + mc_elearning CPTs & meta).
        $course_reply = $this->handle_course_query( $lower, $visitor );
        if ( null !== $course_reply ) {
            return $course_reply;
        }

        // 8. Custom Q&A Knowledge Base.
        $qa_match = $this->search_custom_qa( $message, $options['custom_qa'] );
        if ( $qa_match ) {
            return array(
                'reply'   => $qa_match['answer'],
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        // 9. Search live WordPress content (excluding dashboard/checkout/cart).
        $results = $this->search_wp_content( $message, 2 );
        if ( ! empty( $results ) ) {
            $top     = $results[0];
            $sources = array();
            foreach ( $results as $item ) {
                $sources[] = array( 'title' => $item['title'], 'url' => $item['url'] );
            }
            return array(
                'reply'   => "According to our **{$top['title']}** page:\n\n" . $top['snippet'],
                'visitor' => $visitor,
                'sources' => $sources,
            );
        }

        // 10. Lead-capture fallback.
        $lead_card = ( empty( $visitor['email'] ) && empty( $visitor['phone'] ) ) ? $this->build_lead_card( $visitor ) : null;
        return array(
            'reply'    => "I'd love to help you with that! Share your **name, email, and course interest** below and our team will get right back to you.",
            'leadCard' => $lead_card,
            'visitor'  => $visitor,
            'sources'  => array(),
        );
    }

    /**
     * Handle Course Information (available courses, curriculum, duration, fees)
     * and Course Selling (background-based recommendation + Enroll/Book link).
     */
    private function handle_course_query( $lower, &$visitor ) {
        $courses    = $this->get_mc_courses();
        $elearning  = $this->get_elearning_courses();

        if ( empty( $courses ) && empty( $elearning ) ) {
            return null;
        }

        $is_elearning = (bool) preg_match( '/\b(elearning|e-learning|e learning|online course|online courses|free course|free courses|self[- ]paced|blood test|blood tests|lab report|lab reports)\b/', $lower );
        $is_beginner  = (bool) preg_match( '/\b(beginner|no experience|non-medical|non medical|fresh|zero experience|new to|without medical)\b/', $lower );
        $is_medical   = (bool) preg_match( '/\b(medical|nurse|doctor|paramedic|lab|healthcare|fast track|intensive)\b/', $lower );
        $is_selling   = $is_beginner || $is_medical || (bool) preg_match( '/\b(which course|suggest|recommend|suit|best for me|kaun sa|enroll|buy|book)\b/', $lower );
        $is_info      = (bool) preg_match( '/\b(course|courses|fee|fees|price|cost|kitni|kitna|duration|days|din|syllabus|learn|taught|sikhaya|benefit|benefits|certificate)\b/', $lower );

        // Check if visitor mentioned a specific eLearning course title/keywords.
        $matched_el = null;
        foreach ( $elearning as $el ) {
            $el_words = array_filter( explode( ' ', preg_replace( '/[^a-z0-9\s]/', ' ', strtolower( $el['title'] ) ) ), function ( $w ) {
                return strlen( $w ) >= 4 && ! in_array( $w, array( 'step', 'made', 'easy', 'course', 'online', 'with', 'from', 'your' ), true );
            } );
            $hits = 0;
            foreach ( $el_words as $w ) {
                if ( false !== strpos( $lower, $w ) ) {
                    $hits++;
                }
            }
            if ( $hits >= 2 || ( ! empty( $el_words ) && false !== strpos( $lower, strtolower( $el['title'] ) ) ) ) {
                $matched_el = $el;
                break;
            }
        }

        if ( $matched_el ) {
            $el        = $matched_el;
            $fee       = ( (float) $el['price'] > 0 ) ? '£' . $el['price'] : 'Free Online';
            $lessons   = $el['chapters_count'] ? $el['chapters_count'] . ' lessons' : 'Self-paced lessons';
            $highlights = $el['highlights'] ? "\n\n**What you will learn:**\n" . $el['highlights'] : '';
            $visitor['interestedCourse'] = $el['title'];

            $sources = array(
                array( 'title' => 'Open Course: ' . $el['title'], 'url' => $el['url'] ),
            );
            if ( ! empty( $el['pay_url'] ) && (float) $el['price'] > 0 ) {
                array_unshift( $sources, array( 'title' => 'Enroll Now (' . $fee . ')', 'url' => $el['pay_url'] ) );
            }

            return array(
                'reply'   => "**{$el['title']}** ({$fee} · {$el['duration']} · {$lessons})\n"
                           . "Study Method: {$el['study_method']} · Award: {$el['awarding']}.{$highlights}\n\n"
                           . "You can register/sign in directly on the course page to start learning and earn your certificate!",
                'visitor' => $visitor,
                'sources' => $sources,
            );
        }

        if ( $is_elearning && ! empty( $elearning ) ) {
            $lines   = array();
            $sources = array();
            foreach ( $elearning as $el ) {
                $fee       = ( (float) $el['price'] > 0 ) ? '£' . $el['price'] : 'Free';
                $lessons   = $el['chapters_count'] ? ' · ' . $el['chapters_count'] . ' lessons' : '';
                $lines[]   = "• **{$el['title']}** ({$fee} · {$el['duration']}{$lessons})";
                $sources[] = array( 'title' => 'View: ' . $el['title'], 'url' => $el['url'] );
            }

            return array(
                'reply'   => "Here are our **Online eLearning Courses** (100% online with verifiable certificate):\n\n"
                           . implode( "\n", $lines )
                           . "\n\nClick any course below to preview free chapters, sign up, and start learning at your own pace!",
                'visitor' => $visitor,
                'sources' => array_slice( $sources, 0, 3 ),
            );
        }

        if ( ! $is_selling && ! $is_info ) {
            return null;
        }

        if ( empty( $courses ) && ! empty( $elearning ) ) {
            $lines   = array();
            $sources = array();
            foreach ( $elearning as $el ) {
                $fee       = ( (float) $el['price'] > 0 ) ? '£' . $el['price'] : 'Free';
                $lessons   = $el['chapters_count'] ? ' · ' . $el['chapters_count'] . ' lessons' : '';
                $lines[]   = "• **{$el['title']}** ({$fee} · {$el['duration']}{$lessons})";
                $sources[] = array( 'title' => 'View: ' . $el['title'], 'url' => $el['url'] );
            }
            return array(
                'reply'   => "Here are our available **Online eLearning Courses**:\n\n" . implode( "\n", $lines ),
                'visitor' => $visitor,
                'sources' => array_slice( $sources, 0, 3 ),
            );
        }

        // If logged in and asking for a recommendation without specifying medical/beginner, personalize from their enrollment history.
        if ( is_user_logged_in() && $is_selling && ! $is_beginner && ! $is_medical ) {
            $user_id  = get_current_user_id();
            $enrolled = get_user_meta( $user_id, '_mlms_enrolled_courses', true );
            if ( is_array( $enrolled ) && ! empty( $enrolled ) ) {
                foreach ( $courses as $c ) {
                    if ( ! in_array( $c['id'], $enrolled, true ) ) {
                        $rec_name = $c['short_title'] ?: $c['title'];
                        $rec_fee  = $c['price'] ? '£' . $c['price'] : 'Free';
                        $dur      = $c['duration'] ? " ({$c['duration']})" : '';
                        $benefits = $c['highlights'] ? "\n\n**Why this fits you next:**\n" . $c['highlights'] : '';
                        $visitor['interestedCourse'] = $rec_name;
                        return array(
                            'reply'   => "Based on your enrolled course history, I recommend **{$rec_name}** — **{$rec_fee}**{$dur}.{$benefits}",
                            'visitor' => $visitor,
                            'sources' => array(
                                array( 'title' => 'Enroll / Book ' . $rec_name, 'url' => $c['paypal_url'] ?: $c['url'] ),
                                array( 'title' => 'View Course Details', 'url' => $c['url'] ),
                            ),
                        );
                    }
                }
            }
        }

        // Recommend a specific course if medical or beginner background detected.
        if ( $is_beginner || $is_medical ) {
            $picked = $courses[0];
            foreach ( $courses as $c ) {
                $hay = strtolower( $c['title'] . ' ' . $c['short_title'] . ' ' . $c['audience'] );
                if ( $is_beginner && ( false !== strpos( $hay, 'beginner' ) || false !== strpos( $hay, 'non-medical' ) ) ) {
                    $picked = $c;
                    break;
                }
                if ( $is_medical && false !== strpos( $hay, 'medical' ) && false === strpos( $hay, 'non-medical' ) ) {
                    $picked = $c;
                    break;
                }
            }

            $visitor['interestedCourse'] = $picked['short_title'] ?: $picked['title'];
            $fee      = $picked['price'] ? '£' . $picked['price'] : 'Free / Contact us';
            $duration = $picked['duration'] ? " ({$picked['duration']})" : '';
            $benefits = $picked['highlights'] ? "\n\n**What you will learn & benefits:**\n" . $picked['highlights'] : '';
            $enroll   = $picked['paypal_url'] ?: $picked['url'];

            $show_lead = empty( $visitor['email'] ) && empty( $visitor['phone'] );

            return array(
                'reply'    => "Based on your background, I recommend **{$visitor['interestedCourse']}** — **{$fee}**{$duration}.{$benefits}\n\nReady to reserve your seat or want full details sent to you?",
                'leadCard' => $show_lead ? $this->build_lead_card( $visitor ) : null,
                'visitor'  => $visitor,
                'sources'  => array(
                    array( 'title' => 'Enroll / Book ' . $visitor['interestedCourse'], 'url' => $enroll ),
                    array( 'title' => 'View Course Details', 'url' => $picked['url'] ),
                ),
            );
        }

        // General Course Info (list both In-Clinic & Online eLearning courses with fees & duration).
        $lines   = array();
        $sources = array();
        foreach ( $courses as $c ) {
            $name     = $c['short_title'] ?: $c['title'];
            $fee      = $c['price'] ? '£' . $c['price'] : 'Free';
            $dur      = $c['duration'] ? ' · ' . $c['duration'] : '';
            $aud      = $c['audience'] ? ' — *For: ' . $c['audience'] . '*' : '';
            $lines[]  = "• **{$name}** ({$fee}{$dur}){$aud}";
            $sources[] = array(
                'title' => 'Enroll / View: ' . $name,
                'url'   => $c['paypal_url'] ?: $c['url'],
            );
        }

        $el_block = '';
        if ( ! empty( $elearning ) ) {
            $el_lines = array();
            foreach ( $elearning as $el ) {
                $fee       = ( (float) $el['price'] > 0 ) ? '£' . $el['price'] : 'Free';
                $lessons   = $el['chapters_count'] ? ' · ' . $el['chapters_count'] . ' lessons' : '';
                $el_lines[] = "• **{$el['title']}** ({$fee} · {$el['duration']}{$lessons})";
                if ( count( $sources ) < 4 ) {
                    $sources[] = array(
                        'title' => 'eLearning: ' . $el['title'],
                        'url'   => $el['url'],
                    );
                }
            }
            $el_block = "\n\n**Online eLearning Courses:**\n" . implode( "\n", $el_lines );
        }

        $extra = '';
        if ( preg_match( '/\b(learn|taught|sikhaya|syllabus|benefit|benefits)\b/', $lower ) && ! empty( $courses[0]['highlights'] ) ) {
            $extra = "\n\n**Key Training Topics:**\n" . $courses[0]['highlights'];
        }

        return array(
            'reply'   => "Here are our available **In-Clinic Phlebotomy Courses**:\n\n" . implode( "\n", $lines ) . $el_block . $extra . "\n\nTell me if you have a **medical background**, are a **beginner**, or want **online eLearning**, and I'll recommend the best option for you!",
            'visitor' => $visitor,
            'sources' => array_slice( $sources, 0, 4 ),
        );
    }

    /**
     * Fetch live Clinic Courses (`mc_course`) with their structured meta fields.
     */
    private function get_mc_courses() {
        $post_type = post_type_exists( 'mc_course' ) ? 'mc_course' : 'mlms_course';
        $posts     = get_posts(
            array(
                'post_type'      => $post_type,
                'post_status'    => 'publish',
                'posts_per_page' => 10,
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
            )
        );

        $list = array();
        foreach ( $posts as $p ) {
            $raw_hl = trim( (string) get_post_meta( $p->ID, '_mc_highlights', true ) );
            $hl_fmt = '';
            if ( $raw_hl ) {
                $items  = array_slice( preg_split( '/\r\n|\r|\n/', $raw_hl ), 0, 4 );
                $hl_fmt = implode( "\n", array_map( function ( $x ) { return '– ' . trim( $x ); }, $items ) );
            }

            $list[] = array(
                'id'          => $p->ID,
                'title'       => wp_strip_all_tags( $p->post_title ),
                'short_title' => wp_strip_all_tags( (string) get_post_meta( $p->ID, '_mc_short_title', true ) ),
                'price'       => get_post_meta( $p->ID, '_mc_price', true ),
                'duration'    => wp_strip_all_tags( (string) get_post_meta( $p->ID, '_mc_duration', true ) ),
                'audience'    => wp_strip_all_tags( (string) get_post_meta( $p->ID, '_mc_audience', true ) ),
                'paypal_url'  => esc_url_raw( (string) get_post_meta( $p->ID, '_mc_paypal_url', true ) ),
                'highlights'  => $hl_fmt,
                'url'         => get_permalink( $p->ID ),
            );
        }

        return $list;
    }

    /**
     * Fetch live Online eLearning Courses (`mc_elearning`) with their structured meta & chapter count.
     */
    private function get_elearning_courses() {
        if ( ! post_type_exists( 'mc_elearning' ) ) {
            return array();
        }
        $posts = get_posts(
            array(
                'post_type'      => 'mc_elearning',
                'post_status'    => 'publish',
                'posts_per_page' => 12,
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
            )
        );

        $list = array();
        foreach ( $posts as $p ) {
            $meta = function_exists( 'mc_lms_get_course_meta' ) ? mc_lms_get_course_meta( $p->ID ) : array(
                'price'        => get_post_meta( $p->ID, '_mc_el_price', true ),
                'duration'     => get_post_meta( $p->ID, '_mc_el_duration', true ) ?: 'Self-Paced',
                'study_method' => get_post_meta( $p->ID, '_mc_el_study_method', true ) ?: '100% Online / Flexible Study',
                'awarding'     => get_post_meta( $p->ID, '_mc_el_awarding', true ) ?: 'Maxis Healthcare CPD Certificate',
                'pay_url'      => get_post_meta( $p->ID, '_mc_el_pay_url', true ),
                'learn'        => get_post_meta( $p->ID, '_mc_el_learn', true ),
                'glance'       => get_post_meta( $p->ID, '_mc_el_glance', true ),
            );
            $chapters = function_exists( 'mc_lms_get_course_chapters' ) ? mc_lms_get_course_chapters( $p->ID ) : (array) get_post_meta( $p->ID, '_mc_el_chapters', true );

            $raw_hl = trim( (string) ( ! empty( $meta['learn'] ) ? $meta['learn'] : ( $meta['glance'] ?? '' ) ) );
            $hl_fmt = '';
            if ( $raw_hl ) {
                $items  = array_slice( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw_hl ) ) ), 0, 4 );
                $hl_fmt = implode( "\n", array_map( function ( $x ) { return '– ' . $x; }, $items ) );
            }

            $list[] = array(
                'id'             => $p->ID,
                'title'          => wp_strip_all_tags( $p->post_title ),
                'price'          => $meta['price'] ?? '0',
                'duration'       => wp_strip_all_tags( (string) ( $meta['duration'] ?? 'Self-Paced' ) ),
                'study_method'   => wp_strip_all_tags( (string) ( $meta['study_method'] ?? '100% Online' ) ),
                'awarding'       => wp_strip_all_tags( (string) ( $meta['awarding'] ?? 'Certificate Included' ) ),
                'pay_url'        => esc_url_raw( (string) ( $meta['pay_url'] ?? '' ) ),
                'chapters_count' => is_array( $chapters ) ? count( $chapters ) : 0,
                'highlights'     => $hl_fmt,
                'url'            => get_permalink( $p->ID ),
            );
        }

        return $list;
    }

    private function handle_conversational_lead_capture( $message, &$visitor ) {
        $detected_email = $this->extract_email( $message );
        $detected_phone = $this->extract_phone( $message );

        if ( $detected_email || $detected_phone ) {
            if ( $detected_email ) {
                $visitor['email'] = $detected_email;
            }
            if ( $detected_phone ) {
                $visitor['phone'] = $detected_phone;
            }
            $visitor['awaiting'] = '';
            $this->save_lead( $visitor );

            $n     = $this->first_name( $visitor['name'] );
            $greet = $n ? "Thanks, **{$n}**!" : 'Thank you!';

            if ( empty( $visitor['name'] ) ) {
                $visitor['awaiting'] = 'name';
                return array(
                    'reply'   => "{$greet} I've saved your contact info. May I also get your **name**?",
                    'visitor' => $visitor,
                    'sources' => array(),
                );
            }

            return array(
                'reply'   => "{$greet} I've saved your details and our team will reach out shortly. Anything else I can help you with?",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        $explicit_intro = (bool) preg_match( '/^(my name is|i am|i\'m|this is|call me)\s+[a-zA-Z]/i', trim( $message ) );
        if ( ( 'name' === $visitor['awaiting'] || $explicit_intro ) && $this->looks_like_name( $message ) ) {
            $clean_name          = $this->clean_name_input( $message );
            $visitor['name']     = $clean_name;
            $visitor['awaiting'] = '';
            $first               = $this->first_name( $clean_name );

            if ( ! empty( $visitor['email'] ) || ! empty( $visitor['phone'] ) ) {
                $this->save_lead( $visitor );
                return array(
                    'reply'   => "Nice to meet you, **{$first}**! I've updated your details for our team.",
                    'visitor' => $visitor,
                    'sources' => array(),
                );
            }

            return array(
                'reply'   => "Nice to meet you, **{$first}**! Which course are you interested in, or what can I help you with today?",
                'visitor' => $visitor,
                'sources' => array(),
            );
        }

        if ( 'name' === $visitor['awaiting'] ) {
            $visitor['awaiting'] = '';
        }

        return null;
    }

    private function save_lead( $visitor ) {
        if ( empty( $visitor['name'] ) && empty( $visitor['email'] ) && empty( $visitor['phone'] ) ) {
            return;
        }

        $title   = ! empty( $visitor['name'] ) ? $visitor['name'] : ( ! empty( $visitor['email'] ) ? $visitor['email'] : $visitor['phone'] );
        $post_id = wp_insert_post(
            array(
                'post_type'   => 'ssa_lead',
                'post_status' => 'publish',
                'post_title'  => sanitize_text_field( $title ),
            )
        );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, '_ssa_name', sanitize_text_field( $visitor['name'] ) );
            update_post_meta( $post_id, '_ssa_email', sanitize_email( $visitor['email'] ) );
            update_post_meta( $post_id, '_ssa_phone', sanitize_text_field( $visitor['phone'] ) );
            update_post_meta( $post_id, '_ssa_course', sanitize_text_field( $visitor['interestedCourse'] ) );
            update_post_meta( $post_id, '_ssa_question', sanitize_text_field( $visitor['lastQuestion'] ) );
        }

        // Sync lead directly into Clinic Bookings -> Leads & Bookings.
        if ( function_exists( 'mc_save_ai_assistant_lead' ) ) {
            mc_save_ai_assistant_lead(
                $visitor['name'],
                $visitor['email'],
                $visitor['phone'],
                $visitor['lastQuestion'],
                'maxis_agent_ai',
                $visitor['interestedCourse']
            );
        }

        $options = ssa_get_options();
        if ( ! empty( $options['notify_email'] ) ) {
            $to      = sanitize_email( $options['notify_email'] );
            $subject = '[' . get_bloginfo( 'name' ) . '] New Course Lead: ' . $title;
            $body    = "New visitor lead from Smart Site Assistant:\n\n"
                     . "Name: " . ( $visitor['name'] ?: 'N/A' ) . "\n"
                     . "Email: " . ( $visitor['email'] ?: 'N/A' ) . "\n"
                     . "Phone: " . ( $visitor['phone'] ?: 'N/A' ) . "\n"
                     . "Interested Course: " . ( $visitor['interestedCourse'] ?: 'General Inquiry' ) . "\n"
                     . "Question: " . ( $visitor['lastQuestion'] ?: 'N/A' ) . "\n";
            if ( $to ) {
                wp_mail( $to, $subject, $body );
            }
        }
    }

    private function build_lead_card( $visitor ) {
        $course_names = array();
        foreach ( $this->get_mc_courses() as $c ) {
            $course_names[] = $c['short_title'] ?: $c['title'];
        }
        foreach ( $this->get_elearning_courses() as $el ) {
            $course_names[] = $el['title'] . ' (eLearning)';
        }
        return array(
            'title'   => 'Get Course Details / Request Callback',
            'name'    => $visitor['name'],
            'email'   => $visitor['email'],
            'phone'   => $visitor['phone'],
            'course'  => $visitor['interestedCourse'],
            'courses' => $course_names,
        );
    }

    public function get_quick_topics( $limit = 3 ) {
        return array(
            array( 'label' => 'Courses & Fees', 'query' => 'What courses are available and what are the fees?' ),
            array( 'label' => 'Online eLearning Courses', 'query' => 'What online eLearning courses are available?' ),
            array( 'label' => 'Which Course Suits Me?', 'query' => 'I am a beginner, which course should I choose?' ),
            array( 'label' => 'Student Login & Certificate', 'query' => 'How do I login and download my certificate?' ),
        );
    }

    private function search_custom_qa( $message, $raw_qa ) {
        if ( empty( $raw_qa ) ) {
            return null;
        }
        $lines      = preg_split( '/\r\n|\r|\n/', trim( $raw_qa ) );
        $keywords   = $this->extract_keywords( $message );
        $lower      = strtolower( $message );
        $best_score = 0;
        $best_qa    = null;

        foreach ( $lines as $line ) {
            if ( false === strpos( $line, '|' ) ) {
                continue;
            }
            list( $q, $a ) = array_map( 'trim', explode( '|', $line, 2 ) );
            if ( '' === $q || '' === $a ) {
                continue;
            }
            $q_lower = strtolower( $q );
            $score   = 0;
            if ( $lower === $q_lower ) {
                $score += 100;
            } elseif ( false !== strpos( $q_lower, $lower ) || false !== strpos( $lower, $q_lower ) ) {
                $score += 45;
            }
            $q_keywords = $this->extract_keywords( $q );
            if ( ! empty( $keywords ) && ! empty( $q_keywords ) ) {
                $matches = 0;
                foreach ( $keywords as $kw ) {
                    foreach ( $q_keywords as $qkw ) {
                        if ( $kw === $qkw || $this->is_stem_match( $kw, $qkw ) ) {
                            $matches++;
                            break;
                        }
                    }
                }
                $score += (int) round( ( $matches / max( 1, count( $keywords ) ) ) * 50 );
            }
            if ( $score > $best_score ) {
                $best_score = $score;
                $best_qa    = array( 'question' => $q, 'answer' => $a );
            }
        }
        return ( $best_score >= 35 ) ? $best_qa : null;
    }

    private function search_wp_content( $query, $limit = 2 ) {
        $options    = ssa_get_options();
        $post_types = ! empty( $options['post_types'] ) && is_array( $options['post_types'] )
            ? $options['post_types']
            : array( 'page', 'post' );

        $posts = get_posts(
            array(
                'post_type'      => $post_types,
                'post_status'    => 'publish',
                'posts_per_page' => 120,
                'no_found_rows'  => true,
            )
        );

        $keywords = $this->extract_keywords( $query );
        $phrase   = strtolower( trim( $query ) );
        $scored   = array();

        foreach ( $posts as $post ) {
            if ( in_array( $post->post_name, $this->excluded_slugs, true ) ) {
                continue;
            }
            $title      = wp_strip_all_tags( $post->post_title );
            $title_low  = strtolower( $title );
            $clean_text = $this->clean_content( $post->post_content );
            $text_low   = strtolower( $clean_text );

            if ( '' === $clean_text ) {
                continue;
            }

            $score = 0;
            if ( strlen( $phrase ) >= 4 ) {
                if ( false !== strpos( $title_low, $phrase ) ) {
                    $score += 50;
                }
                if ( false !== strpos( $text_low, $phrase ) ) {
                    $score += 30;
                }
            }
            foreach ( $keywords as $kw ) {
                if ( false !== strpos( $title_low, $kw ) ) {
                    $score += 18;
                }
                $count = substr_count( $text_low, $kw );
                if ( $count > 0 ) {
                    $score += min( 15, $count * 4 );
                }
            }

            if ( $score >= 10 ) {
                $scored[] = array(
                    'title'   => $title,
                    'url'     => get_permalink( $post->ID ),
                    'score'   => $score,
                    'snippet' => $this->extract_best_snippet( $clean_text, $keywords ),
                );
            }
        }

        usort( $scored, function ( $a, $b ) { return $b['score'] <=> $a['score']; } );
        return array_slice( $scored, 0, $limit );
    }

    private function clean_content( $html ) {
        $text = strip_shortcodes( $html );
        $text = preg_replace( '/\[\/?[a-zA-Z0-9_-]+(?:\s+[^\]]*)?\]/', ' ', $text );
        $text = preg_replace( '/<!--.*?-->/s', ' ', $text );
        $text = preg_replace( '/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $text );
        $text = preg_replace( '/<\/(h[1-6]|p|li|div|tr|blockquote)>/i', '. ', $text );
        $text = wp_strip_all_tags( $text );
        $text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
        $text = preg_replace( '/\s+/', ' ', $text );
        return trim( preg_replace( '/\.\s*\./', '.', $text ) );
    }

    private function extract_best_snippet( $text, $keywords ) {
        $sentences = preg_split( '/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY );
        if ( empty( $sentences ) ) {
            return wp_trim_words( $text, 40, '...' );
        }
        $best_idx   = 0;
        $best_score = -1;
        foreach ( $sentences as $idx => $sentence ) {
            $s_low = strtolower( $sentence );
            $score = 0;
            foreach ( $keywords as $kw ) {
                if ( false !== strpos( $s_low, $kw ) ) {
                    $score += 10;
                }
            }
            if ( $score > $best_score ) {
                $best_score = $score;
                $best_idx   = $idx;
            }
        }
        $chosen = $sentences[ $best_idx ];
        if ( strlen( $chosen ) < 160 && isset( $sentences[ $best_idx + 1 ] ) ) {
            $chosen .= ' ' . $sentences[ $best_idx + 1 ];
        }
        return strlen( $chosen ) > 340 ? wp_trim_words( $chosen, 50, '...' ) : trim( $chosen );
    }

    private function extract_keywords( $text ) {
        $text  = preg_replace( '/[^a-z0-9\s]/', ' ', strtolower( $text ) );
        $parts = preg_split( '/\s+/', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
        $out   = array();
        foreach ( $parts as $w ) {
            if ( strlen( $w ) >= 2 && ! in_array( $w, $this->stop_words, true ) ) {
                $out[] = $w;
            }
        }
        return array_values( array_unique( $out ) );
    }

    private function extract_email( $text ) {
        return preg_match( '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text, $m ) ? sanitize_email( $m[0] ) : '';
    }

    private function extract_phone( $text ) {
        if ( preg_match( '/(?:\+?\d[\d\s\-().]{6,}\d)/', $text, $m ) ) {
            $digits = preg_replace( '/\D/', '', $m[0] );
            if ( strlen( $digits ) >= 7 && strlen( $digits ) <= 15 ) {
                return trim( $m[0] );
            }
        }
        return '';
    }

    private function looks_like_name( $text ) {
        $clean = $this->clean_name_input( $text );
        $words = preg_split( '/\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY );
        if ( empty( $words ) || count( $words ) > 3 || preg_match( '/[0-9?]/', $clean ) ) {
            return false;
        }
        $non_names = array( 'help', 'price', 'cost', 'course', 'courses', 'contact', 'what', 'how', 'yes', 'no', 'login' );
        foreach ( $words as $w ) {
            if ( in_array( strtolower( $w ), $non_names, true ) ) {
                return false;
            }
        }
        return true;
    }

    private function clean_name_input( $text ) {
        $text = preg_replace( '/^(my name is|i am|i\'m|this is|call me)\s+/i', '', trim( $text ) );
        return ucwords( trim( preg_replace( '/[^a-zA-Z\s.\'-]/', '', $text ) ) );
    }

    private function first_name( $name ) {
        $name = trim( (string) $name );
        if ( '' === $name ) {
            return '';
        }
        $parts = preg_split( '/\s+/', $name );
        return $parts[0];
    }

    private function is_stem_match( $a, $b ) {
        if ( strlen( $a ) < 4 || strlen( $b ) < 4 ) {
            return false;
        }
        $len = min( 5, min( strlen( $a ), strlen( $b ) ) );
        return substr( $a, 0, $len ) === substr( $b, 0, $len );
    }

    private function is_greeting( $lower ) {
        $clean = trim( preg_replace( '/[^a-z\s]/', '', $lower ) );
        return in_array( $clean, array( 'hi', 'hii', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening', 'namaste', 'salam' ), true );
    }

    private function is_thanks( $lower ) {
        return (bool) preg_match( '/\b(thanks|thank you|thx|ty|shukriya)\b/', $lower );
    }

    private function is_goodbye( $lower ) {
        return (bool) preg_match( '/\b(bye|goodbye|see you|take care)\b/', $lower );
    }

    private function is_contact_intent( $lower ) {
        return (bool) preg_match( '/\b(contact|call me|callback|call back|quote|enquire|enquiry|talk to|speak to|human|support|reach out)\b/', $lower );
    }

    private function is_student_support_intent( $lower ) {
        return (bool) preg_match( '/\b(login|log in|sign in|password|purchased|purchase|history|my course|my courses|enrolled|progress|certificate|download certificate|portal)\b/', $lower );
    }
}
