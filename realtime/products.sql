BEGIN;
CREATE OR REPLACE FUNCTION public.thong_bao_san_pham() RETURNS trigger
LANGUAGE plpgsql AS $$
BEGIN
    PERFORM pg_notify('sachonline_products', 'changed');
    RETURN NULL;
END;
$$;

DO $$
DECLARE ten_bang text;
BEGIN
    FOREACH ten_bang IN ARRAY ARRAY['sach', 'chude', 'nhaxuatban', 'tacgia', 'vietsach'] LOOP
        EXECUTE format('CREATE OR REPLACE TRIGGER sachonline_products_changed
            AFTER INSERT OR UPDATE OR DELETE OR TRUNCATE ON public.%I
            FOR EACH STATEMENT EXECUTE FUNCTION public.thong_bao_san_pham()', ten_bang);
    END LOOP;
END;
$$;
COMMIT;
